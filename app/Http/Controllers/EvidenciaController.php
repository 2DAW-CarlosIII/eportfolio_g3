<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Requests\EvidenciaRequest;
use App\Models\Evidencia;

class EvidenciaController extends Controller
{
   public const ESTADOS = ['pendiente', 'asignada', 'validada', 'rechazada'];


public function index(Request $request): View
{
    $evidencias = Evidencia::with('estudiante')
        ->when($request->filled('estado'), fn ($q) =>
            $q->where('estado_validacion', $request->query('estado')))
        ->get()
        ->keyBy('id');

    return view('index', [
        'evidencias' => $evidencias,
        'estados' => self::ESTADOS,
    ]);
}

public function show(int $id): View
{
    $evidencia = Evidencia::findOrFail($id);

    return view('show', [
        'id' => $evidencia->id,
        'evidencia' => $evidencia,
    ]);
}
public function create(): View 
{ 
   return view('create'); 
} 
public function edit(int $id): View 
{ 
   $evidencia = Evidencia::findOrFail($id);
    return view('edit', [
         'id' => $id, 
         'evidencia' => $evidencia, 
   ]); 
} 
public function store(EvidenciaRequest $request)
{
$datos = $request->validated(); 

return redirect()->route('evidencias.index')
->with('mensaje', 'Evidencia «' . $request->descripcion . '» creada.');
}

public function update(EvidenciaRequest $request, int $id)
{
Evidencia::findOrFail($id); 

$datos = $request->validated(); 

return redirect()->route('evidencias.show', $id)
->with('mensaje', 'Evidencia «' . $request->descripcion . '» actualizada.');
}
}