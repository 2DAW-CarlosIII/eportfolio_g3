<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\CicloFormativo;
use App\Models\User;

class ModuloFormativo extends Model
{
    protected $table = 'modulos_formativos';

    protected $fillable = [
        'ciclo_formativo_id',
        'codigo_ciclo',
        'nombre',
        'codigo',
        'horas_totales',
        'curso_escolar',
        'centro',
        'descripcion',
    ];

    public function estudiantes(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'matriculas',
            'modulo_formativo_id',
            'estudiante_id'
        )->withTimestamps();
    }

    public function ciclo(): BelongsTo
    {
        return $this->belongsTo(CicloFormativo::class, 'ciclo_formativo_id');
    }
    
    public function docente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'docente_id');
    }
}
