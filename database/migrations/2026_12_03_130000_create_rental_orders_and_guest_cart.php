<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table): void {
            $table->id();
            $table->string('codigo_pedido', 32)->unique();
            $table->string('token_seguimiento', 64)->unique();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nombre_cliente', 150);
            $table->string('correo_cliente', 150);
            $table->string('telefono_cliente', 25);
            $table->enum('metodo_entrega', ['retiro_boutique', 'domicilio_vip'])->default('retiro_boutique');
            $table->string('direccion_envio', 255)->nullable();
            $table->decimal('subtotal_alquiler', 10, 2);
            $table->decimal('monto_deposito_garantia', 10, 2)->default(0);
            $table->decimal('costo_envio', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->decimal('monto_abono', 10, 2);
            $table->decimal('saldo_pendiente', 10, 2);
            $table->string('estado', 30)->default('pendiente_abono');
            $table->string('estado_envio', 30)->default('pendiente');
            $table->string('transportadora', 100)->nullable();
            $table->string('numero_guia', 100)->nullable();
            $table->timestamp('enviado_en')->nullable();
            $table->timestamp('entregado_en')->nullable();
            $table->timestamps();

            $table->index(['estado', 'created_at']);
            $table->index(['estado_envio', 'created_at']);
        });

        Schema::table('reservas', function (Blueprint $table): void {
            $table->dropForeign(['usuario_id']);
            $table->foreignId('usuario_id')->nullable()->change();
            $table->foreign('usuario_id')->references('id')->on('users')->nullOnDelete();
            $table->foreignId('pedido_id')->nullable()->after('usuario_id')
                ->constrained('pedidos')->nullOnDelete();
            $table->decimal('monto_deposito_garantia', 10, 2)->default(0)->after('monto_total_alquiler');
        });

        Schema::table('items_carrito', function (Blueprint $table): void {
            $table->dropForeign(['usuario_id']);
            $table->foreignId('usuario_id')->nullable()->change();
            $table->foreign('usuario_id')->references('id')->on('users')->cascadeOnDelete();
            $table->string('sesion_id', 100)->nullable()->after('usuario_id')->index();
        });

        Schema::create('seguimientos_envio', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos')->cascadeOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('estado', 30);
            $table->string('descripcion', 255);
            $table->timestamps();

            $table->index(['pedido_id', 'created_at']);
        });
    }

    public function down(): void
    {
        if (DB::table('reservas')->whereNull('usuario_id')->exists()) {
            throw new RuntimeException('No se puede revertir la migración mientras existan reservas de clientes invitados.');
        }

        DB::table('items_carrito')->whereNull('usuario_id')->delete();
        Schema::dropIfExists('seguimientos_envio');

        Schema::table('reservas', function (Blueprint $table): void {
            $table->dropForeign(['pedido_id']);
            $table->dropForeign(['usuario_id']);
            $table->dropColumn(['pedido_id', 'monto_deposito_garantia']);
            $table->foreignId('usuario_id')->nullable(false)->change();
            $table->foreign('usuario_id')->references('id')->on('users')->restrictOnDelete();
        });

        Schema::dropIfExists('pedidos');

        Schema::table('items_carrito', function (Blueprint $table): void {
            $table->dropForeign(['usuario_id']);
            $table->dropIndex(['sesion_id']);
            $table->dropColumn('sesion_id');
            $table->foreignId('usuario_id')->nullable(false)->change();
            $table->foreign('usuario_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
