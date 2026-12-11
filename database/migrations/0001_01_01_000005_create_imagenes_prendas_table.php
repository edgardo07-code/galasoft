<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imagenes_prendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prenda_id')
                ->constrained('prendas')
                ->cascadeOnDelete();
            $table->string('url_imagen', 255);
            $table->boolean('es_principal')->default(false);
            $table->unsignedInteger('orden')->default(0);
            $table->timestamps();

            $table->index(['prenda_id', 'orden'], 'idx_imagenes_prenda_orden');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagenes_prendas');
    }
};
