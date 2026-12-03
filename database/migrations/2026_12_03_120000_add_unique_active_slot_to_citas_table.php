<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table): void {
            $table->string('slot_activo', 30)->nullable()->unique();
        });

        DB::table('citas')
            ->whereIn('estado', ['agendada', 'reprogramada'])
            ->orderBy('id')
            ->get(['id', 'fecha_cita', 'hora_cita'])
            ->each(function (object $cita): void {
                DB::table('citas')
                    ->where('id', $cita->id)
                    ->update(['slot_activo' => $cita->fecha_cita.' '.$cita->hora_cita]);
            });
    }

    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table): void {
            $table->dropUnique(['slot_activo']);
            $table->dropColumn('slot_activo');
        });
    }
};
