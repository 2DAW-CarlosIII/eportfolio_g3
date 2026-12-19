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
        Schema::create('modulos_formativos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ciclo_formativo_id');
            $table->longText('nombre');
            $table->char('codigo', 25);
            $table->integer('horas_totales');
            $table->string('curso_escolar', 25)->nullable();
            $table->string('centro', 25)->nullable();
            $table->unsignedBigInteger('docente_id')->nullable();
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modulos_formativos');
    }
};
