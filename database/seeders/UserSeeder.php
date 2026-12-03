<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Se omitieron los usuarios y permisos de demostración en producción.');

            return;
        }

        $passwords = $this->passwordsFromEnvironment();

        $roles = [
            'administrador' => [
                'ver-citas',
                'gestionar-citas',
                'ver-inventario',
                'gestionar-inventario',
                'gestionar-ajustes',
                'ver-pedidos',
                'gestionar-pedidos',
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

        foreach ($roles as $name => $permissions) {
            $role = Role::findOrCreate($name, 'web');

            foreach ($permissions as $permission) {
                Permission::findOrCreate($permission, 'web');
            }

            $role->syncPermissions($permissions);
        }

        $usuarios = [
            [
                'name' => 'Administrador Atelier',
                'email' => 'admin@galasoft.co',
                'password' => $passwords['administrador'],
                'telefono' => '+57 300 111 2233',
                'role' => 'administrador',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Elena Morales (Modista Jefe)',
                'email' => 'modista@galasoft.co',
                'password' => $passwords['modista_sastre'],
                'telefono' => '+57 300 444 5566',
                'role' => 'modista_sastre',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'María Camila Restrepo',
                'email' => 'camila.restrepo@correo.com',
                'password' => $passwords['cliente'],
                'telefono' => '+57 315 890 1234',
                'role' => 'cliente',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Valeria Mendoza',
                'email' => 'valeria.mendoza@correo.com',
                'password' => $passwords['cliente'],
                'telefono' => '+57 310 555 6789',
                'role' => 'cliente',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($usuarios as $usuario) {
            $role = $usuario['role'];
            unset($usuario['role']);

            $user = User::updateOrCreate(['email' => $usuario['email']], $usuario);
            $user->syncRoles($role);
        }
    }

    private function passwordsFromEnvironment(): array
    {
        $passwordKeys = [
            'administrador' => 'DEMO_ADMIN_PASSWORD',
            'modista_sastre' => 'DEMO_STAFF_PASSWORD',
            'cliente' => 'DEMO_CLIENT_PASSWORD',
        ];
        $passwords = [];
        $missing = [];

        foreach ($passwordKeys as $role => $key) {
            $password = config('galasoft.demo_passwords.'.$role);

            if (! is_string($password) || $password === '') {
                $missing[] = $key;

                continue;
            }

            $passwords[$role] = Hash::make($password);
        }

        if ($missing !== []) {
            throw new RuntimeException(
                'Define estas variables antes de cargar los usuarios de demostración: '.implode(', ', $missing).'.'
            );
        }

        return $passwords;
    }
}
