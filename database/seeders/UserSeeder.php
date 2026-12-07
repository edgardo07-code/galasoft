<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\AtelierRolePermissions;
use App\Support\TenantContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Se omitieron los usuarios y permisos de demostración en producción.');

            return;
        }

        $passwords = $this->passwordsFromEnvironment();

        app(AtelierRolePermissions::class)->ensureAll();

        $usuarios = [
            [
                'name' => 'Administrador Atelier',
                'email' => 'admin@galasoft.co',
                'password' => $passwords['administrador'],
                'telefono' => '+57 300 111 2233',
                'role' => 'administrador',
                'tipo_cuenta' => User::ACCOUNT_STAFF,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Elena Morales (Modista Jefe)',
                'email' => 'modista@galasoft.co',
                'password' => $passwords['modista_sastre'],
                'telefono' => '+57 300 444 5566',
                'role' => 'modista_sastre',
                'tipo_cuenta' => User::ACCOUNT_STAFF,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'María Camila Restrepo',
                'email' => 'camila.restrepo@correo.com',
                'password' => $passwords['cliente'],
                'telefono' => '+57 315 890 1234',
                'role' => 'cliente',
                'tipo_cuenta' => User::ACCOUNT_CUSTOMER,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Valeria Mendoza',
                'email' => 'valeria.mendoza@correo.com',
                'password' => $passwords['cliente'],
                'telefono' => '+57 310 555 6789',
                'role' => 'cliente',
                'tipo_cuenta' => User::ACCOUNT_CUSTOMER,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($usuarios as $usuario) {
            $role = $usuario['role'];
            unset($usuario['role']);

            $user = User::updateOrCreate(
                [
                    'empresa_id' => app(TenantContext::class)->requireId(),
                    'tipo_cuenta' => $usuario['tipo_cuenta'],
                    'email' => $usuario['email'],
                ],
                $usuario
            );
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
