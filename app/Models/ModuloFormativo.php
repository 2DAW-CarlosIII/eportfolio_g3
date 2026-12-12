<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuloFormativo extends Model
{
    protected $table = 'modulos_formativos';
    protected $fillable = [
        'codigo_ciclo',
        'nombre',
        'codigo',
        'horas_totales',
        'curso_escolar',
        'centro',
        'descripcion',
    ];
    
}
