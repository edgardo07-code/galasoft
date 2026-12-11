<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prendas', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('categoria_id');
            $table->string('nombre', 180);
            $table->string('slug', 200)->unique();
            $table->text('descripcion');
            $table->string('composicion_tela', 150);
            $table->decimal('tarifa_alquiler_dia', 10, 2);
            $table->decimal('deposito_garantia', 10, 2)->default(0);
            $table->string('url_imagen', 255)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->foreign('categoria_id')
                ->references('id')
                ->on('categorias')
                ->restrictOnDelete();

            $table->index(['categoria_id', 'activo'], 'idx_prendas_catalogo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prendas');
    }
};
