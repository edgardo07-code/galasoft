<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    private const ROLE_PERMISSIONS = [
        'administrador' => ['ver-pedidos', 'gestionar-pedidos'],
        'modista_sastre' => ['ver-pedidos', 'gestionar-pedidos'],
        'cliente' => ['ver-mis-pedidos'],
    ];

    public function up(): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        foreach (self::ROLE_PERMISSIONS as $roleName => $permissionNames) {
            $role = Role::findOrCreate($roleName, 'web');
            $permissions = [];

            foreach ($permissionNames as $permissionName) {
                $permissions[] = Permission::findOrCreate($permissionName, 'web');
            }

            $role->givePermissionTo($permissions);
        }

        $registrar->forgetCachedPermissions();
    }

    public function down(): void
    {
        foreach (self::ROLE_PERMISSIONS as $roleName => $permissionNames) {
            $role = Role::findByName($roleName, 'web');
            $role->revokePermissionTo($permissionNames);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
