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

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        // Synchronize locale preferences upon login
        if (! empty($user->locale)) {
            $request->session()->put('locale', $user->locale);
        } elseif ($request->session()->has('locale')) {
            $user->update(['locale' => $request->session()->get('locale')]);
        }

        // Redirect based on the authenticated user's role
        return match ($user->role) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'operator' => redirect()->intended(route('operator.dashboard')),
            default => redirect()->intended(route('customer.dashboard')),
        };
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $locale = $request->session()->get('locale', app()->getLocale());

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if (! empty($locale)) {
            $request->session()->put('locale', $locale);
            app()->setLocale($locale);
        }

        return redirect()->route('login')->with('status', __('auth.logged_out_status'));
    }
}
