<?php

namespace App\Console\Commands;

use App\Models\Empresa;
use App\Models\User;
use App\Services\AtelierRolePermissions;
use App\Support\TenantContext;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CreateAdministratorCommand extends Command
{
    protected $signature = 'galasoft:create-administrator';

    protected $description = 'Crea el primer administrador de GalaSoft desde la consola del servidor';

    public function handle(AtelierRolePermissions $roles, TenantContext $tenant): int
    {
        $empresa = Empresa::where('slug', config('galasoft.tenant_default_slug'))->first();

        if (! $empresa) {
            $this->error('Primero debe existir la empresa configurada como tenant legado.');

            return self::FAILURE;
        }

        $tenant->set($empresa);
        $role = $roles->ensure('administrador');

        if ($role->users()->exists()) {
            $this->error('Ya existe una cuenta administradora. Cree las cuentas adicionales desde el panel de usuarios.');

            return self::FAILURE;
        }

        $data = [
            'name' => $this->ask('Nombre completo'),
            'email' => $this->ask('Correo electrónico'),
            'password' => $this->secret('Contraseña (mínimo 12 caracteres)'),
            'password_confirmation' => $this->secret('Confirme la contraseña'),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')
                    ->where('empresa_id', $empresa->id)
                    ->where('tipo_cuenta', User::ACCOUNT_STAFF),
            ],
            'password' => ['required', 'confirmed', Password::min(12)->letters()->mixedCase()->numbers()->symbols()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        DB::transaction(function () use ($data, $role): void {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'tipo_cuenta' => User::ACCOUNT_STAFF,
            ]);
            $user->assignRole($role);
        });

        $this->info('Administrador creado. Inicie sesión en /login.');

        return self::SUCCESS;
    }
}
