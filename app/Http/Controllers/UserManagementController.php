<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AtelierRolePermissions;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(string $empresa): View
    {
        return view('usuarios.index', [
            'usuarios' => User::where('tipo_cuenta', User::ACCOUNT_STAFF)->with('roles')->orderBy('name')->paginate(20),
            'roles' => $this->staffRoles(app(AtelierRolePermissions::class)),
        ]);
    }

    public function create(string $empresa, AtelierRolePermissions $roles): View
    {
        return view('usuarios.create', ['roles' => $this->staffRoles($roles)]);
    }

    public function store(Request $request, string $empresa, AtelierRolePermissions $roles): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')
                    ->where('empresa_id', app(TenantContext::class)->requireId())
                    ->where('tipo_cuenta', User::ACCOUNT_STAFF),
            ],
            'telefono' => ['nullable', 'string', 'max:25'],
            'role' => ['required', Rule::in(array_keys($this->staffRoles($roles)))],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        DB::transaction(function () use ($data, $roles): void {
            $role = $roles->findAssignable($data['role']);
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'telefono' => $data['telefono'] ?? null,
                'password' => $data['password'],
                'tipo_cuenta' => User::ACCOUNT_STAFF,
            ]);
            $user->assignRole($role);
        });

        return redirect()
            ->route('usuarios.index')
            ->with('status', 'La cuenta fue creada con el rol seleccionado.');
    }

    public function updateRole(Request $request, string $empresa, User $user, AtelierRolePermissions $roles): RedirectResponse
    {
        abort_unless($user->tipo_cuenta === User::ACCOUNT_STAFF, 404);

        $data = $request->validate([
            'role' => ['required', Rule::in(array_keys($this->staffRoles($roles)))],
        ]);

        if ($user->hasRole('administrador') && $data['role'] !== 'administrador'
            && User::role('administrador')->where('activo', true)->count() <= 1) {
            return back()->withErrors(['role' => 'No se puede quitar el rol del único administrador activo.']);
        }

        $user->syncRoles($roles->findAssignable($data['role']));

        return redirect()->route('usuarios.index')->with('status', 'Rol actualizado.');
    }

    public function updateStatus(Request $request, string $empresa, User $user): RedirectResponse
    {
        abort_unless($user->tipo_cuenta === User::ACCOUNT_STAFF, 404);

        $data = $request->validate(['activo' => ['required', 'boolean']]);

        if ($user->is(auth()->user()) && ! $data['activo']) {
            return back()->withErrors(['activo' => 'No puedes desactivar tu propia cuenta.']);
        }

        if ($user->hasRole('administrador') && ! $data['activo']
            && User::role('administrador')->where('activo', true)->count() <= 1) {
            return back()->withErrors(['activo' => 'No se puede desactivar el único administrador activo.']);
        }

        $user->forceFill(['activo' => (bool) $data['activo']])->save();

        return redirect()->route('usuarios.index')->with('status', 'Estado de la cuenta actualizado.');
    }

    /**
     * @return array<string, string>
     */
    private function staffRoles(AtelierRolePermissions $roles): array
    {
        $assignableRoles = $roles->assignableRoles();
        unset($assignableRoles[User::ACCOUNT_CUSTOMER]);

        return $assignableRoles;
    }
}
