<?php
// app/Http/Middleware/CheckPlanFeature.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPlanFeature
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $feature): Response
    {
        $user = $request->user();
        
        if ($user->role=='contractor' && !$user->hasFeature($feature)) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Feature not available with your current plan'], 403);
            }
            return redirect()->route('membership.plans')->with('error', 'This feature is not available with your current plan. Please upgrade.');
        }
        
        return $next($request);
    }
}