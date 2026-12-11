<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const NEW_EMAIL_INDEX = 'users_empresa_type_email_unique';

    private const OLD_EMAIL_INDEX = 'users_empresa_email_unique';

    /**
     * Idempotente: MySQL no revierte los cambios de estructura si una
     * ejecución anterior falló a la mitad, así que cada paso comprueba
     * si ya está aplicado.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'tipo_cuenta')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('tipo_cuenta', 20)->default('personal');
            });
        }

        $customerIds = DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_type', User::class)
            ->where('roles.name', 'cliente')
            ->whereColumn('roles.empresa_id', 'users.empresa_id')
            ->select('model_has_roles.model_id');

        DB::table('users')
            ->whereIn('id', $customerIds)
            ->update(['tipo_cuenta' => User::ACCOUNT_CUSTOMER]);

        // Primero se crea el índice nuevo (menos restrictivo) y después se
        // elimina el viejo, para que empresa_id nunca quede sin índice.
        if (! Schema::hasIndex('users', self::NEW_EMAIL_INDEX)) {
            Schema::table('users', function (Blueprint $table): void {
                $table->unique(['empresa_id', 'tipo_cuenta', 'email'], self::NEW_EMAIL_INDEX);
            });
        }

        if (Schema::hasIndex('users', self::OLD_EMAIL_INDEX)) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropUnique(self::OLD_EMAIL_INDEX);
            });
        }
    }

    public function down(): void
    {
        $duplicatesExist = DB::table('users')
            ->select('empresa_id', 'email')
            ->groupBy('empresa_id', 'email')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicatesExist) {
            throw new RuntimeException('No se puede revertir la separación: hay correos compartidos entre cuentas de clientes y personal.');
        }

        if (! Schema::hasIndex('users', self::OLD_EMAIL_INDEX)) {
            Schema::table('users', function (Blueprint $table): void {
                $table->unique(['empresa_id', 'email'], self::OLD_EMAIL_INDEX);
            });
        }

        if (Schema::hasIndex('users', self::NEW_EMAIL_INDEX)) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropUnique(self::NEW_EMAIL_INDEX);
            });
        }

        if (Schema::hasColumn('users', 'tipo_cuenta')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropColumn('tipo_cuenta');
            });
        }
    }
};
