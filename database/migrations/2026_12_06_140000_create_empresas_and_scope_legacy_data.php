<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TENANT_TABLES = [
        'users',
        'categorias',
        'prendas',
        'imagenes_prendas',
        'unidades_prenda',
        'items_carrito',
        'reservas',
        'pagos',
        'citas',
        'ajustes_atelier',
        'pedidos',
        'seguimientos_envio',
        'roles',
    ];

    public function up(): void
    {
        Schema::create('empresas', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre_comercial', 120);
            $table->string('slug', 100)->unique();
            $table->string('identificacion', 50)->nullable();
            $table->string('email_contacto', 150)->nullable();
            $table->string('telefono', 40)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });

        $now = now();
        $legacyEmpresaId = DB::table('empresas')->insertGetId([
            'nombre_comercial' => 'GalaSoft Atelier',
            'slug' => config('galasoft.tenant_default_slug', 'gala-atelier'),
            'activa' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        foreach (self::TENANT_TABLES as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->foreignId('empresa_id')->nullable()->constrained('empresas')->restrictOnDelete();
            });

            DB::table($tableName)->whereNull('empresa_id')->update(['empresa_id' => $legacyEmpresaId]);

            Schema::table($tableName, function (Blueprint $table): void {
                $table->unsignedBigInteger('empresa_id')->nullable(false)->change();
            });
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('activo')->default(true);
        });

        $this->replaceUnique('users', 'users_email_unique', ['empresa_id', 'email'], 'users_empresa_email_unique');
        $this->replaceUnique('categorias', 'categorias_slug_unique', ['empresa_id', 'slug'], 'categorias_empresa_slug_unique');
        $this->replaceUnique('prendas', 'prendas_slug_unique', ['empresa_id', 'slug'], 'prendas_empresa_slug_unique');
        $this->replaceUnique('unidades_prenda', 'unidades_prenda_sku_unique', ['empresa_id', 'sku'], 'unidades_prenda_empresa_sku_unique');
        $this->replaceUnique('reservas', 'reservas_codigo_reserva_unique', ['empresa_id', 'codigo_reserva'], 'reservas_empresa_codigo_unique');
        $this->replaceUnique('pedidos', 'pedidos_codigo_pedido_unique', ['empresa_id', 'codigo_pedido'], 'pedidos_empresa_codigo_unique');
        $this->replaceUnique('citas', 'citas_slot_activo_unique', ['empresa_id', 'slot_activo'], 'citas_empresa_slot_activo_unique');
        $this->replaceUnique('ajustes_atelier', null, ['empresa_id'], 'ajustes_atelier_empresa_unique');
        $this->replaceUnique('roles', 'roles_name_guard_name_unique', ['empresa_id', 'name', 'guard_name'], 'roles_empresa_name_guard_unique');
    }

    public function down(): void
    {
        throw new RuntimeException('La conversión a multiempresa no se revierte automáticamente para evitar mezclar datos tenant.');
    }

    private function replaceUnique(string $tableName, ?string $oldIndex, array $columns, string $newIndex): void
    {
        Schema::table($tableName, function (Blueprint $table) use ($oldIndex, $columns, $newIndex): void {
            if ($oldIndex !== null) {
                $table->dropUnique($oldIndex);
            }

            $table->unique($columns, $newIndex);
        });
    }
};
