<?php
// app/Http/Middleware/CheckSubscription.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $feature = null): Response
    {
        $user = $request->user();
        
        // Allow admin access to everything
        if ($user && $user->isAdmin()) {
            return $next($request);
        }
        
        // Routes that are always accessible
        $allowedRoutes = [
            'membership.plans',
            'membership.checkout',
            'membership.processPayment',
            'membership.success',
            'membership.cancel',
            'logout'
        ];
        
        if (in_array($request->route()->getName(), $allowedRoutes)) {
            return $next($request);
        }
        
        // Check if user has active subscription
        $activeSubscription = $user?->activeSubscription();
        
        if (!$activeSubscription) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Subscription required'], 403);
            }
            return redirect()->route('membership.plans')->with('error', 'You need an active subscription to access this feature.');
        }
        
        // Check specific feature access if provided
        if ($feature && !$activeSubscription->plan->hasFeature($feature)) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Your plan does not include this feature'], 403);
            }
            return redirect()->route('membership.plans')->with('error', 'Your current plan does not include this feature. Upgrade your plan to access it.');
        }
        
        // Check if subscription is about to expire (7 days warning)
        if ($activeSubscription->ends_at->subDays(7)->isPast() && !$request->session()->has('subscription_warning_shown')) {
            $request->session()->put('subscription_warning_shown', true);
            return redirect()->route('membership.plans')->with('warning', "Your subscription will expire on {$activeSubscription->ends_at->format('M j, Y')}. Please renew to avoid service interruption.");
        }
        
        return $next($request);
    }
}