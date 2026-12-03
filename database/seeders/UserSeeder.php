<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            [
                'name' => 'Administrador Atelier',
                'email' => 'admin@galasoft.co',
                'password' => $this->passwordFromEnvironment('DEMO_ADMIN_PASSWORD'),
                'telefono' => '+57 300 111 2233',
                'rol' => 'administrador',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Elena Morales (Modista Jefe)',
                'email' => 'modista@galasoft.co',
                'password' => $this->passwordFromEnvironment('DEMO_STAFF_PASSWORD'),
                'telefono' => '+57 300 444 5566',
                'rol' => 'modista_sastre',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'María Camila Restrepo',
                'email' => 'camila.restrepo@correo.com',
                'password' => $this->passwordFromEnvironment('DEMO_CLIENT_PASSWORD'),
                'telefono' => '+57 315 890 1234',
                'rol' => 'cliente',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Valeria Mendoza',
                'email' => 'valeria.mendoza@correo.com',
                'password' => $this->passwordFromEnvironment('DEMO_CLIENT_PASSWORD'),
                'telefono' => '+57 310 555 6789',
                'rol' => 'cliente',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($usuarios as $usuario) {
            User::updateOrCreate(
                ['email' => $usuario['email']],
                $usuario
            );
        }
    }

    private function passwordFromEnvironment(string $variable): string
    {
        $password = env($variable);

        if (! is_string($password) || $password === '') {
            throw new RuntimeException("Define {$variable} antes de cargar los usuarios de demostración.");
        }

        return Hash::make($password);
    }
}