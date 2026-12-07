<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $permission = Permission::findOrCreate('gestionar-usuarios', 'web');
        Role::findOrCreate('administrador', 'web')->givePermissionTo($permission);
    }

    public function down(): void
    {
        $role = Role::findByName('administrador', 'web');

        if ($role->hasPermissionTo('gestionar-usuarios')) {
            $role->revokePermissionTo('gestionar-usuarios');
        }

        Permission::findByName('gestionar-usuarios', 'web')->delete();
    }
};
