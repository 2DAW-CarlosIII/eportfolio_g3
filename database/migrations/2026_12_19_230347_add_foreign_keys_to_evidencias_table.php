<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('evidencias', function (Blueprint $table) {
            $table->foreign('estudiante_id')
                ->references('id')->on('users')
                ->cascadeOnDelete();

            $table->foreign('tarea_id')
                ->references('id')->on('tareas')
                ->cascadeOnDelete();

            // En SQLite, añadir claves ajenas reconstruye la tabla y se pierde la lista cerrada del enum
            $table->enum('estado_validacion', ['pendiente', 'validada', 'rechazada', 'asignada'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evidencias', function (Blueprint $table) {
            $table->dropForeign(['estudiante_id']);
            $table->dropForeign(['tarea_id']);
        });
    }
};
