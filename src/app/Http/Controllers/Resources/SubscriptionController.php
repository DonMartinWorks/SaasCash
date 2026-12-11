<?php

namespace App\Http\Controllers\Resources;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Cashier\Subscription;

class SubscriptionController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        $subscription = $request->user()->subscription('default');

        if (!$subscription) {
            return redirect()->route('plans');
        }

        $currentPlan = $user->subscribedToPrice(config('services.stripe.price_ai_yearly'), 'default') ? 'yearly' : 'monthly';

        $nextBillingDate = $this->getNextBillingDate($subscription);

        return Inertia::render('Subscriptions/Manage', [
            'subscription' => [
                'plan' => $currentPlan,
                'price' => $currentPlan === 'yearly'
                    ? (int) config('services.stripe.price_view_yearly')
                    : (int) config('services.stripe.price_view_monthly'),
                'status_label' => $this->buildStatusLabel($subscription, $nextBillingDate),
                'on_grace_period' => $subscription->onGracePeriod(),
                'next_billing_date' => $nextBillingDate,
                'ends_at' => $subscription->ends_at?->toIso8601String(),
                'canceled' => $subscription->canceled()
            ]
        ]);
    }

    /**
     * Show the form for swap monthly or yearly plans for the specified resource.
     */
    public function swap(Request $request, string $plan): RedirectResponse
    {
        $prices = [
            'monthly' => config('services.stripe.price_ai_monthly'),
            'yearly' => config('services.stripe.price_ai_yearly')
        ];

        abort_unless(isset($prices[$plan]), 404);


        $user = $request->user();
        $subscription = $user->subscription('default');
        $currentPlan = $user->subscribedToPrice(
            config('services.stripe.price_ai_yearly'),
            'default'
        ) ? 'yearly' : 'monthly';

        if ($currentPlan === 'yearly' && $plan === 'monthly') {
            return back()->with('error', 'No es posible cambiar de plan anual a mensual.');
        }

        if ($currentPlan === $plan) {
            return back()->with('error', 'Ya estás en este plan.');
        }

        $subscription->swap($prices[$plan]);

        cache()->forget("stripe.next_billing.{$subscription->id}");

        return redirect()
            ->route('subscription.manage')
            ->with('success', '¡Bienvenido/a al plan anual! - Disfruta de tu ahorro.');
    }

    /**
     * Cancel the specified resource in storage.
     */
    public function cancel(Request $request): RedirectResponse
    {
        $request->user()->subscription('default')->cancel();

        return back()->with('success', 'Tu susccripción ha sido cancelada, mantendrás el acceso hasta el final del periodo pagado.');
    }

    /**
     * Resume the specified resource from storage.
     */
    public function resume(Request $request)
    {
        $request->user()->subscription('default')->resume();

        return back()->with('success', '¡Bienvenido/a de vuelta! Tu suscripción se reanudo.');
    }

    /**
     * Retrieve and cache the next billing date for a Stripe subscription.
     *
     * Fetches the underlying Stripe subscription to read `current_period_end`
     * from the first item, formats it as an ISO-8601 string, and caches the
     * result for one hour. Returns `null` if no period end exists or an error occurs.
     *
     * @param Subscription $subscription  Billable subscription model instance (e.g., Laravel Cashier Subscription).
     *
     * @return string|null  ISO-8601 formatted next billing date, or `null` if unavailable.
     */
    private function getNextBillingDate(Subscription $subscription): ?string
    {
        return cache()->remember(
            "stripe.next_billing.{$subscription->id}",
            now()->addHours(1),
            function () use ($subscription) {
                try {
                    $stripe = $subscription->asStripeSubscription();

                    $periodEnd = $stripe->items->data[0]->current_period_end ?? null;

                    return $periodEnd
                        ? Carbon::createFromTimestamp($periodEnd)->toIso8601String()
                        : null;
                } catch (\Exception $e) {
                    logger()->error('Error obteniendo next billing date', [
                        'error' => $e->getMessage(),
                        'subscription_id' => $subscription->id,
                    ]);
                    return null;
                }
            }
        );
    }

    /**
     * Build a UI status payload describing a subscription's current state.
     *
     * Evaluates ended, grace-period, incomplete/past-due, and active states in
     * priority order, returning a localized status label, helper description,
     * optional ISO-8601 date, and display color.
     *
     * @param  Subscription $subscription     Billable subscription model instance (e.g., Laravel Cashier Subscription).
     * @param  string|null  $nextBillingDate  ISO-8601 formatted next billing date, if available.
     *
     * @return array{text: string, description: string, date: ?string, color: string}  Status display metadata.
     */
    private function buildStatusLabel(Subscription $subscription, ?string $nextBillingDate): array
    {
        if ($subscription->ended()) {
            return [
                'text' => 'Suscripción terminada',
                'description' => 'Terminó el: ',
                'date' => $subscription->ends_at?->toIso8601String(),
                'color' => 'gray',
            ];
        }

        if ($subscription->onGracePeriod()) {
            return [
                'text' => 'Cancelada',
                'description' => 'Acceso hasta: ',
                'date' => $subscription->ends_at?->toIso8601String(),
                'color' => 'orange',
            ];
        }

        if ($subscription->hasIncompletePayment() || $subscription->pastDue()) {
            if ($this->latestInvoiceIsPaid($subscription)) {
                return [
                    'text' => 'Suscripción Activa',
                    'description' => 'Tu próximo cobro será el: ',
                    'color' => 'green',
                    'date' => $nextBillingDate,
                ];
            }

            if ($subscription->hasIncompletePayment()) {
                return [
                    'text' => 'Pago por confirmar',
                    'description' => 'Completa la verificación de tu tarjeta',
                    'date' => null,
                    'color' => 'red',
                ];
            }

            return [
                'text' => 'Pago pendiente',
                'description' => 'Actualiza tu método de pago para continuar',
                'date' => null,
                'color' => 'red',
            ];
        }

        return [
            'text' => 'Suscripción Activa',
            'description' => 'Tu próximo cobro será el ',
            'color' => 'green',
            'date' => $nextBillingDate,
        ];
    }

    /**
     * Determine whether the subscription's latest Stripe invoice is paid.
     *
     * Retrieves the subscription's `latest_invoice` from Stripe and checks if its
     * status equals `'paid'`. Returns `false` when no latest invoice exists or
     * when retrieving it throws an exception.
     *
     * @param  Subscription $subscription  Billable subscription model instance (e.g., Laravel Cashier Subscription).
     *
     * @return bool  `true` if the latest invoice is paid, `false` otherwise.
     */
    private function latestInvoiceIsPaid(Subscription $subscription): bool
    {
        try {
            $stripeSub = $subscription->asStripeSubscription();
            if (!$stripeSub->latest_invoice) {
                return false;
            }

            $invoice = \Laravel\Cashier\Cashier::stripe()
                ->invoices
                ->retrieve($stripeSub->latest_invoice);

            return $invoice->status === 'paid';
        } catch (\Exception $e) {
            logger()->error('Error verificando invoice', [
                'error' => $e->getMessage(),
                'subscription_id' => $subscription->id,
            ]);
            return false;
        }
    }
}
