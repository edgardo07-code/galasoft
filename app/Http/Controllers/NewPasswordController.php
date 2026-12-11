<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PasswordResetService;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    public function editCustomer(
        string $empresa,
        string $user,
        string $token,
        TenantContext $tenant,
        PasswordResetService $service,
    ): View|RedirectResponse {
        $target = $this->customerTarget($user, $tenant, $service);

        if (! $service->tokenIsValid($target, $token)) {
            return $this->invalidCustomerLink($empresa);
        }

        return view('auth.passwords.tienda-reset', [
            'user' => $target,
            'token' => $token,
        ]);
    }

    public function updateCustomer(
        Request $request,
        string $empresa,
        string $user,
        string $token,
        TenantContext $tenant,
        PasswordResetService $service,
    ): RedirectResponse {
        $target = $this->customerTarget($user, $tenant, $service);

        if (! $service->tokenIsValid($target, $token)) {
            return $this->invalidCustomerLink($empresa);
        }

        $data = $this->validatePassword($request);

        $service->reset($target, $data['password']);

        return redirect()
            ->route('login', ['empresa' => $empresa])
            ->with('status', __('passwords.reset'));
    }

    public function editStaff(
        string $user,
        string $token,
        TenantContext $tenant,
        PasswordResetService $service,
    ): View|RedirectResponse {
        $target = $this->staffTarget($user, $tenant, $service);

        if (! $service->tokenIsValid($target, $token)) {
            return $this->invalidStaffLink();
        }

        return view('auth.passwords.equipo-reset', [
            'user' => $target,
            'token' => $token,
        ]);
    }

    public function updateStaff(
        Request $request,
        string $user,
        string $token,
        TenantContext $tenant,
        PasswordResetService $service,
    ): RedirectResponse {
        $target = $this->staffTarget($user, $tenant, $service);

        if (! $service->tokenIsValid($target, $token)) {
            return $this->invalidStaffLink();
        }

        $data = $this->validatePassword($request);

        $service->reset($target, $data['password']);

        return redirect()
            ->route('platform.login')
            ->with('status', __('passwords.reset'));
    }

    /**
     * @return array{password: string}
     */
    private function validatePassword(Request $request): array
    {
        return $request->validate([
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ], [], [
            'password' => 'contraseña',
        ]);
    }

    private function customerTarget(
        string $routeKey,
        TenantContext $tenant,
        PasswordResetService $service,
    ): User {
        $user = $service->findUser($routeKey);

        abort_unless($user !== null && $user->activo && $user->empresa?->activa, 404);
        abort_unless($user->tipo_cuenta === User::ACCOUNT_CUSTOMER, 404);
        abort_unless($tenant->id() !== null && (int) $user->empresa_id === (int) $tenant->id(), 404);

        return $user;
    }

    private function staffTarget(
        string $routeKey,
        TenantContext $tenant,
        PasswordResetService $service,
    ): User {
        abort_if($tenant->empresa() !== null, 404);

        $user = $service->findUser($routeKey);

        abort_unless($user !== null && $user->activo && $user->empresa?->activa, 404);
        abort_unless($user->tipo_cuenta === User::ACCOUNT_STAFF, 404);

        return $user;
    }

    private function invalidCustomerLink(string $empresa): RedirectResponse
    {
        return redirect()
            ->route('password.request', ['empresa' => $empresa])
            ->withErrors(['token' => __('passwords.token')]);
    }

    private function invalidStaffLink(): RedirectResponse
    {
        return redirect()
            ->route('platform.password.request')
            ->withErrors(['token' => __('passwords.token')]);
    }
}
