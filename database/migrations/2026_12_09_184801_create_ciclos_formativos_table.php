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
        Schema::create('ciclos_formativos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('familia_profesional_id');
            $table->tinyText('nombre');
            $table->tinyText('codigo');
            $table->enum('grado', ['basico', 'medio', 'superior']);
            $table->longText('descripcion')->nullable();
            $table->unique(['codigo','familia_profesional_id']); //con esto no digo que codfigo o fpi deba ser unico, sino que la combinacion de los dos debe ser unica, es decir, que no puede haber dos ciclos con el mismo codigo dentro de la misma familia profesional  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ciclos_formativos');
    }
};
