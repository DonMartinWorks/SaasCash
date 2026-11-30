<?php

namespace App\Http\Controllers\Resources;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SubscriptionController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Request $request): Response|RedirectResponse
    {
        $subscribed = $request->user()->subscribed('default');

        if(!$subscribed) {
            return redirect()->route('plans');
        }

        return Inertia::render('Subscriptions/Manage', [
            'subscribed' => $subscribed
        ]);
    }

    /**
     * Show the form for swap monthly or yearly plans for the specified resource.
     */
    public function swap(Request $request,string $plan)
    {
        //
    }

    /**
     * Cancel the specified resource in storage.
     */
    public function cancel(Request $request, string $plan)
    {
        //
    }

    /**
     * Resume the specified resource from storage.
     */
    public function resume(Request $request, string $plan)
    {
        //
    }
}
