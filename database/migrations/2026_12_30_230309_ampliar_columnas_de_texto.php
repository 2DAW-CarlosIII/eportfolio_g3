<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

//las columnas eran más cortas que el max de los Form Request: en MariaDB guardar daría un error 500
//esta comprobacion la he hecho con un pentesting con una ia local
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('modulos_formativos', function (Blueprint $table) {
            $table->string('codigo', 50)->change();
            $table->string('centro')->nullable()->change();
        });

        Schema::table('ciclos_formativos', function (Blueprint $table) {
            $table->string('nombre')->change();
            $table->string('codigo', 50)->change();
            // SQLite reconstruye la tabla y pierde la lista cerrada del enum: se vuelve a declarar.
            $table->enum('grado', ['basico', 'medio', 'superior'])->change();
        });

        Schema::table('evidencias', function (Blueprint $table) {
            $table->string('url', 2048)->change();
            $table->enum('estado_validacion', ['pendiente', 'validada', 'rechazada', 'asignada'])->change();
        });
    }

    public function down(): void
    {
        Schema::table('modulos_formativos', function (Blueprint $table) {
            $table->char('codigo', 25)->change();
            $table->string('centro', 25)->nullable()->change();
        });

        Schema::table('ciclos_formativos', function (Blueprint $table) {
            $table->tinyText('nombre')->change();
            $table->tinyText('codigo')->change();
            $table->enum('grado', ['basico', 'medio', 'superior'])->change();
        });

        Schema::table('evidencias', function (Blueprint $table) {
            $table->string('url')->change();
            $table->enum('estado_validacion', ['pendiente', 'validada', 'rechazada', 'asignada'])->change();
        });
    }
};