<?php

namespace App\Http\Controllers;

use App\Http\Requests\ModuloFormativoRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\ModuloFormativo;
use App\Models\CicloFormativo;

class ModuloFormativoController extends Controller
{
    public function index(Request $request): View
    {
        $modulos = ModuloFormativo::orderBy('nombre');

        if ($request->has('curso')) {
            $curso = $request->input('curso');
            $modulos->where('curso_escolar', $request->string('curso'));
            $cantidadModulos = $modulos->count();
        }

        $moduloFormativo = $modulos->get();
        
        return view('modulos-formativos.index', [
            'modulosFormativos' => $moduloFormativo, 
            'cantidad' => $cantidadModulos ?? $modulos->count(), 
            'horas' => $moduloFormativo->sum('horas_totales')
            ]);
    }

    public function show(int $id): View
    {
        // abort_unless(isset($this->modulosFormativos[$id]), 404);

        $modulosFormativos = ModuloFormativo::findOrFail($id);
        $ciclo = CicloFormativo::find($modulosFormativos->ciclo_formativo_id)?->codigo;

        return view('modulos-formativos.show', [
            'modulosFormativos' => $modulosFormativos,
            'cicloCodigo' => $ciclo
        ]);
    }

    public function create(): View
    {
        return view('modulos-formativos.create');
    }

    public function store(ModuloFormativoRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        
        return redirect()->route('modulos-formativos.index')->with('mensaje', "Módulo formativo «{$datos['nombre']}» creado.");
    }

    public function edit(int $id): View
    {
        // abort_unless(isset($this->modulosFormativos[$id]), 404);
        $modulosFormativos = ModuloFormativo::findOrFail($id);
        $ciclo = CicloFormativo::find($modulosFormativos->ciclo_formativo_id)?->codigo;

        return view('modulos-formativos.edit', [
            'modulosFormativos' => $modulosFormativos,
            'cicloCodigo' => $ciclo
        ]);
    }

    public function update(ModuloFormativoRequest $request, int $id): RedirectResponse
    {
        // abort_unless(isset($this->modulosFormativos[$id]), 404);
        $datos = $request->validated();

        $modulosFormativos = ModuloFormativo::findOrFail($id);
        
        $modulosFormativos->update($datos);

        return redirect()->route('modulos-formativos.show', $id)->with('mensaje', 'Módulo formativo «' . $datos['nombre'] . '» actualizado.');
    }
}
