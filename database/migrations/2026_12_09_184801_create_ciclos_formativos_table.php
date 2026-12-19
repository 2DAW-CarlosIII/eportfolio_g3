<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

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
        //sacado de un ejemplo de stackoverflow para el test, en este caso solo se teste el insert pero invluire el update por si acaso
        //https://stackoverflow.com/questions/38223158/laravel-migration-adding-check-constraints-in-table
            if (DB::getDriverName() === 'sqlite') {
                DB::statement("
                    CREATE TRIGGER ciclos_grado_valido_insert
                    BEFORE INSERT ON ciclos_formativos
                    WHEN NEW.grado NOT IN ('basico', 'medio', 'superior')
                    BEGIN
                        SELECT RAISE(ABORT, 'grado no permitido');
                    END
                ");

                DB::statement(
                    "CREATE TRIGGER ciclos_grado_valido_update
                    BEFORE UPDATE OF grado ON ciclos_formativos
                    WHEN NEW.grado NOT IN ('basico', 'medio', 'superior')
                    BEGIN
                        SELECT RAISE(ABORT, 'grado no permitido');
                    END"
                    ); 
            }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //lo mismo que en el up, si es sqlite hay que borrar los triggers
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('DROP TRIGGER IF EXISTS ciclos_grado_valido_update');
            DB::statement('DROP TRIGGER IF EXISTS ciclos_grado_valido_insert');
        }
        Schema::dropIfExists('ciclos_formativos');
    }
};
