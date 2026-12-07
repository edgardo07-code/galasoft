<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AtelierRolePermissions;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleManagementController extends Controller
{
    public function index(string $empresa, AtelierRolePermissions $roles): View
    {
        $staffRoles = $roles->assignableRoles();
        unset($staffRoles[User::ACCOUNT_CUSTOMER]);

        return view('usuarios.roles', [
            'roles' => $staffRoles,
            'permissions' => $roles->permissionLabels(),
        ]);
    }

    public function store(Request $request, string $empresa, AtelierRolePermissions $roles): RedirectResponse
    {
        $allowedPermissions = array_keys($roles->permissionLabels());
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-z][a-z0-9_]*$/',
                Rule::unique('roles', 'name')->where('empresa_id', app(TenantContext::class)->requireId())
                    ->where('guard_name', 'web'),
            ],
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => ['required', 'string', Rule::in($allowedPermissions)],
        ]);

        $roles->createCustom($data['name'], $data['permissions']);

        return redirect()
            ->route('usuarios.roles')
            ->with('status', 'Rol creado para esta empresa.');
    }
}
