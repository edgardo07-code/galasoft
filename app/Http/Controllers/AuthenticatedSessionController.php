<?php

namespace App\Http\Controllers;

use App\Services\RentalCartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request, RentalCartService $cart): RedirectResponse
    {
        $guestCartSessionId = $request->session()->getId();
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $user = $request->user();

        if ($user->hasRole('cliente')) {
            $cart->claimGuestCart($user, $guestCartSessionId);
        } else {
            $cart->forgetGuestCart($guestCartSessionId);
        }

        $request->session()->regenerate();

        $destination = Auth::user()->hasRole('cliente')
            ? route('catalogo.index')
            : route('citas.index');

        return redirect()->to($destination);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('catalogo.index')->with('status', 'Sesión cerrada correctamente.');
    }
}
