<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarea extends Model
{
    protected $table = 'tareas';

    protected $fillable = [
        'fecha_apertura',
        'fecha_cierre',
        'activo',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'datetime',
            'fecha_cierre' => 'datetime',
            'activo' => 'boolean',
        ];
    }

    public function evidencias(): HasMany
    {
        return $this->hasMany(Evidencia::class);
    }
}
