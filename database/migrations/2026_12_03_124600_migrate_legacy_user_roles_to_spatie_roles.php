<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $rolePivot = $columnNames['role_pivot_key'] ?? 'role_id';
        $modelMorphKey = $columnNames['model_morph_key'] ?? 'model_id';

        foreach (DB::table('users')->select('id', 'rol')->orderBy('id')->get() as $user) {
            $roleId = DB::table($tableNames['roles'])
                ->where('name', $user->rol)
                ->where('guard_name', 'web')
                ->value('id');

            if ($roleId === null) {
                $roleId = DB::table($tableNames['roles'])->insertGetId([
                    'name' => $user->rol,
                    'guard_name' => 'web',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table($tableNames['model_has_roles'])->insertOrIgnore([
                $rolePivot => $roleId,
                'model_type' => User::class,
                $modelMorphKey => $user->id,
            ]);
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('rol');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('rol')->default('cliente');
        });

        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $rolePivot = $columnNames['role_pivot_key'] ?? 'role_id';
        $modelMorphKey = $columnNames['model_morph_key'] ?? 'model_id';

        $assignments = DB::table($tableNames['model_has_roles'])
            ->join($tableNames['roles'], $tableNames['roles'].'.id', '=', $tableNames['model_has_roles'].'.'.$rolePivot)
            ->where($tableNames['model_has_roles'].'.model_type', User::class)
            ->orderBy($tableNames['model_has_roles'].'.'.$modelMorphKey)
            ->get([
                $tableNames['model_has_roles'].'.'.$modelMorphKey.' as user_id',
                $tableNames['roles'].'.name as role_name',
            ]);

        foreach ($assignments->unique('user_id') as $assignment) {
            DB::table('users')
                ->where('id', $assignment->user_id)
                ->update(['rol' => $assignment->role_name]);
        }
    }
};
