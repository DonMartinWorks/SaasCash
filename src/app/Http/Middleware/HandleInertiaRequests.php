<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'layouts.inertia';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $subscribed = $request->user()?->subscribed('default') ?? false;

        if (!$user) {
            return [
                ...parent::share($request),
                'flash' => [
                    'success' => fn() => $request->session()->get('success'),
                    'error' => fn() => $request->session()->get('error'),
                    'warning' => fn() => $request->session()->get('warning'),
                    'info' => fn() => $request->session()->get('info'),
                    'status' => fn() => $request->session()->get('status')
                ],
                'user' => null
            ];
        }

        return [
            ...parent::share($request),
            'flash' => [
                'success' => fn() => $request->session()->get('success'),
                'error' => fn() => $request->session()->get('error'),
                'warning' => fn() => $request->session()->get('warning'),
                'info' => fn() => $request->session()->get('info'),
                'status' => fn() => $request->session()->get('status')
            ],
            'user' => [
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email
                ],
                'subscribed' => $subscribed,
                'plan' => $subscribed ? ($user->subscribedToPrice(config('services.stripe.price_ai_yearly'), 'default')
                    ? 'yearly'
                    : 'monthly')
                    : null
            ]
        ];
    }
}
