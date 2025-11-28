<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }
    
    public function createConsumerForm()
    {
        return view('auth.consumer');
    }
    
    public function createContractorForm()
    {
        return view('auth.contractor');
    }
    
    public function signupForm()
    {
        return view('auth.signup');
    }
    
    public function createBuyerForm()
    {
        return view('auth.buyer');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Get the authenticated user
        $user = Auth::user();
        
        // Redirect based on user role
        if ($user->role === 'contractor') {
            return redirect()->intended(route('contractor.welcome', absolute: false));
        } elseif ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }
        
        // Default redirect for consumers and other roles
        return redirect()->intended(route('home', absolute: false));
    }
    
    // public function store(LoginRequest $request): RedirectResponse
    // {
    //     $request->authenticate();

    //     $request->session()->regenerate();

    //     return redirect()->intended(route('home', absolute: false));
    // }
    
    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
    
    public function destroyEsp(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->intended(route('espanishHome', absolute: false));
    }
    
    
}
