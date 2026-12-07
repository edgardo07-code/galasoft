<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AtelierRolePermissions;
use App\Services\RentalCartService;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(string $empresa): View
    {
        return view('auth.register');
    }

    public function store(
        Request $request,
        string $empresa,
        RentalCartService $cart,
        AtelierRolePermissions $roles,
        TenantContext $tenant
    ): RedirectResponse {
        $guestCartSessionId = $request->session()->getId();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('users', 'email')
                    ->where('empresa_id', $tenant->requireId())
                    ->where('tipo_cuenta', User::ACCOUNT_CUSTOMER),
            ],
            'telefono' => ['nullable', 'string', 'max:25'],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $user = DB::transaction(function () use ($data, $roles): User {
            $role = $roles->ensure('cliente');
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'telefono' => $data['telefono'] ?? null,
                'password' => $data['password'],
                'tipo_cuenta' => User::ACCOUNT_CUSTOMER,
            ]);
            $user->assignRole($role);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        $cart->claimGuestCart($user, $guestCartSessionId);

        return redirect()
            ->route('catalogo.index')
            ->with('status', 'Cuenta de cliente creada correctamente.');
    }
}
