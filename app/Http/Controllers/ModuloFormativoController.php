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

        $moduloFormativo = ModuloFormativo::findOrFail($id);

        return view('modulos-formativos.show', [
            'moduloFormativo' => $moduloFormativo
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
        $moduloFormativo = ModuloFormativo::findOrFail($id);

        return view('modulos-formativos.edit', [
            'moduloFormativo' => $moduloFormativo
        ]);
    }

    public function update(ModuloFormativoRequest $request, int $id): RedirectResponse
    {
        // abort_unless(isset($this->modulosFormativos[$id]), 404);

        $datos = $request->validated();

        $moduloFormativo = ModuloFormativo::findOrFail($id);
        $moduloFormativo->nombre = $request->input('nombre')->validated();
        
        return redirect()->route('modulos-formativos.show', ['id' => $id])->with('mensaje', "Módulo formativo «{$datos['nombre']}» actualizado.");
    }
}
