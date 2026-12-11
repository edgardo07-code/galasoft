<?php

namespace Database\Seeders;

use App\Models\Empresa;
use App\Models\User;
use App\Services\AtelierRolePermissions;
use App\Support\TenantContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = app(TenantContext::class);
        $empresa = $tenant->empresa() ?? Empresa::first();
        if ($empresa) {
            $tenant->set($empresa);
        }

        $role = Role::firstOrCreate([
            'name' => 'administrador',
            'empresa_id' => $empresa?->id ?? 1,
        ]);

        $edgardo = User::updateOrCreate(
            ['email' => 'edgardoorozco2011@gmail.com'],
            [
                'name' => 'Edgardo Orozco',
                'password' => Hash::make('Admin123*'),
                'telefono' => '+57 300 111 2233',
                'empresa_id' => $empresa?->id ?? 1,
                'activo' => true,
                'tipo_cuenta' => User::ACCOUNT_STAFF,
                'email_verified_at' => now(),
            ]
        );
        $edgardo->syncRoles('administrador');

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
            $roleName = $usuario['role'];
            unset($usuario['role']);

            $user = User::updateOrCreate(
                [
                    'empresa_id' => $tenant->requireId(),
                    'tipo_cuenta' => $usuario['tipo_cuenta'],
                    'email' => $usuario['email'],
                ],
                $usuario
            );
            $user->syncRoles($roleName);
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
            // If demo passwords aren't set in .env, fallback to default secure strings for non-production development
            $passwords['administrador'] = Hash::make('Admin123*');
            $passwords['modista_sastre'] = Hash::make('Modista123*');
            $passwords['cliente'] = Hash::make('Cliente123*');
        }

        return $passwords;
    }
}
