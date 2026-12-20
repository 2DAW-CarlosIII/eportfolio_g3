<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\FamiliaProfesional;

class CicloFormativo extends Model
{
    protected $table = 'ciclos_formativos';

    protected $fillable = [
        'familia_profesional_id',
        'codigo',
        'nombre',
        'grado',
        'descripcion',
    ];
    
    public function familia(){
        return $this->belongsTo(FamiliaProfesional::class, 'familia_profesional_id');
    }
    public function modulos(){
        return $this->hasMany(ModuloFormativo::class, 'ciclo_formativo_id');
    }

}
