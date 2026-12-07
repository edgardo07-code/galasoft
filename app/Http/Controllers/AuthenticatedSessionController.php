<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\RentalCartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(string $empresa): View
    {
        return view('auth.login');
    }

    public function store(Request $request, string $empresa, RentalCartService $cart): RedirectResponse
    {
        $guestCartSessionId = $request->session()->getId();
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            ...$credentials,
            'tipo_cuenta' => User::ACCOUNT_CUSTOMER,
        ], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $user = $request->user();

        if (! $user->activo
            || $user->tipo_cuenta !== User::ACCOUNT_CUSTOMER
            || ! $user->hasRole('cliente')) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => $user->activo
                    ? __('auth.customer_login_only')
                    : __('auth.failed'),
            ]);
        }

        if ($user->hasRole('cliente')) {
            $cart->claimGuestCart($user, $guestCartSessionId);
        } else {
            $cart->forgetGuestCart($guestCartSessionId);
        }

        $request->session()->regenerate();

        return redirect()->route('catalogo.index');
    }

    public function destroy(Request $request, string $empresa): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('catalogo.index')->with('status', 'Sesión cerrada correctamente.');
    }
}
