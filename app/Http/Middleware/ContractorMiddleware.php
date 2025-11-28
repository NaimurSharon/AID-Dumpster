<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContractorMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            // User is not logged in
            return redirect('/login')->with('error', 'You must be logged in to access this page.');
        }

        if (Auth::user()->role !== 'contractor') {
            // User is logged in but not a contractor
            return redirect('/')->with('error', 'Only contractors can access that page.');
        }

        // User is authenticated and is a contractor
        return $next($request);
    }
}
