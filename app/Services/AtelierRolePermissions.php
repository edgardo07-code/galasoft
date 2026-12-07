<?php

namespace App\Services;

use App\Models\Role;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Spatie\Permission\Models\Permission;

class AtelierRolePermissions
{
    private const DEFINITIONS = [
        'administrador' => [
            'ver-citas',
            'gestionar-citas',
            'ver-inventario',
            'gestionar-inventario',
            'gestionar-ajustes',
            'ver-pedidos',
            'gestionar-pedidos',
            'gestionar-usuarios',
        ],
        'modista_sastre' => [
            'ver-citas',
            'gestionar-citas',
            'ver-inventario',
            'gestionar-inventario',
            'ver-pedidos',
            'gestionar-pedidos',
        ],
        'cliente' => ['ver-mis-pedidos'],
    ];

    private const PERMISSION_LABELS = [
        'ver-citas' => 'Consultar agenda de citas',
        'gestionar-citas' => 'Crear y actualizar citas',
        'ver-inventario' => 'Consultar inventario',
        'gestionar-inventario' => 'Crear y modificar inventario',
        'gestionar-ajustes' => 'Administrar ajustes de la empresa',
        'ver-pedidos' => 'Consultar pedidos de la empresa',
        'gestionar-pedidos' => 'Actualizar pedidos y envíos',
        'ver-mis-pedidos' => 'Consultar pedidos propios',
    ];

    public function labels(): array
    {
        return [
            'administrador' => 'Administrador',
            'modista_sastre' => 'Modista o sastre',
            'cliente' => 'Cliente',
        ];
    }

    public function permissionLabels(): array
    {
        return self::PERMISSION_LABELS;
    }

    public function assignableRoles(): array
    {
        return Role::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (Role $role): array => [$role->name => $this->labels()[$role->name] ?? str($role->name)->replace('_', ' ')->title()->toString()])
            ->all();
    }

    public function findAssignable(string $name): Role
    {
        return Role::query()->where('name', $name)->where('guard_name', 'web')->firstOrFail();
    }

    public function createCustom(string $name, array $permissionNames): Role
    {
        if (array_key_exists($name, self::DEFINITIONS)) {
            throw new InvalidArgumentException('Ese nombre está reservado para un rol del sistema.');
        }

        $allowed = array_keys(self::PERMISSION_LABELS);
        if (array_diff($permissionNames, $allowed) !== []) {
            throw new InvalidArgumentException('El rol incluye permisos que no son administrables por la empresa.');
        }

        return DB::transaction(function () use ($name, $permissionNames): Role {
            $role = Role::create(['name' => $name, 'guard_name' => 'web']);
            $permissions = array_map(
                fn (string $permission): Permission => Permission::findOrCreate($permission, 'web'),
                array_values(array_unique($permissionNames))
            );
            $role->syncPermissions($permissions);

            return $role;
        });
    }

    public function ensure(string $name): Role
    {
        if (! array_key_exists($name, self::DEFINITIONS)) {
            throw new InvalidArgumentException('El rol solicitado no está permitido.');
        }

        $role = Role::findOrCreate($name, 'web');
        $permissions = array_map(
            fn (string $permission): Permission => Permission::findOrCreate($permission, 'web'),
            self::DEFINITIONS[$name]
        );

        $role->syncPermissions($permissions);

        return $role;
    }

    public function ensureAll(): void
    {
        foreach (array_keys(self::DEFINITIONS) as $name) {
            $this->ensure($name);
        }
    }
}
