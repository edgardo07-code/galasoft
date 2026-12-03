<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login', ['accountType' => 'atelier']);
    }

    public function createClient(): View
    {
        return view('auth.login', ['accountType' => 'cliente']);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->authenticate($request, 'atelier');
    }

    public function storeClient(Request $request): RedirectResponse
    {
        return $this->authenticate($request, 'cliente');
    }

    private function authenticate(Request $request, string $accountType): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $allowedRoles = $accountType === 'cliente'
            ? ['cliente']
            : ['administrador', 'modista_sastre'];

        if (! in_array(Auth::user()->rol, $allowedRoles, true)) {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Las credenciales no corresponden a este tipo de acceso.',
            ]);
        }

        $request->session()->regenerate();

        $destination = $accountType === 'cliente'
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
