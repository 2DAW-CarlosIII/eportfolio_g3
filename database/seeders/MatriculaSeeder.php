<?php

namespace Database\Seeders;

use App\Models\ModuloFormativo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatriculaSeeder extends Seeder
{
    public function run(): void
    {
        $cicloDapw3Id = DB::table('ciclos_formativos')
            ->where('codigo', 'DAPW3')
            ->value('id');

        $modulosSegundoIds = ModuloFormativo::where('ciclo_formativo_id', $cicloDapw3Id)
            ->where('curso_escolar', 'SEGUNDO')
            ->pluck('id');

        $modulosPrimeroIds = ModuloFormativo::where('ciclo_formativo_id', $cicloDapw3Id)
            ->where('curso_escolar', 'PRIMERO')
            ->pluck('id');

        $ana = User::find(1);
        if ($ana) {
            $ana->modulosMatriculados()->attach($modulosSegundoIds);
        }

        $otrosUsuarios = User::where('id', '!=', 1)->get();
        foreach ($otrosUsuarios as $usuario) {
            $usuario->modulosMatriculados()->attach($modulosPrimeroIds);
        }
    }
}
