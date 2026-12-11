<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PasswordResetService;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerPasswordResetLinkController extends Controller
{
    public function create(string $empresa): View
    {
        return view('auth.passwords.tienda-email');
    }

    public function store(
        Request $request,
        string $empresa,
        TenantContext $tenant,
        PasswordResetService $service,
    ): RedirectResponse {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:150'],
        ]);

        $empresaActual = $tenant->empresa();

        abort_if($empresaActual === null, 404);

        $candidates = $service->candidates(
            $data['email'],
            User::ACCOUNT_CUSTOMER,
            (int) $empresaActual->id,
        );

        if ($candidates->count() === 1) {
            $service->sendResetLink($candidates->first());
        }

        return redirect()
            ->route('password.request', ['empresa' => $empresa])
            ->with('status', __('passwords.sent'));
    }
}
