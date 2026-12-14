<?php

namespace App\Http\Controllers;

use App\Http\Requests\ModuloFormativoRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\ModuloFormativo;
use App\Models\CicloFormativo;

class ModuloFormativoController extends Controller
{
    public function index(Request $request): View
    {
        $modulo = ModuloFormativo::all();
        if ($request->has('curso_escolar')) {
            $curso = $request->input('curso_escolar');
            $modulo = ModuloFormativo::where('curso_escolar', $curso)->get();
            $cantidadModulos = $modulo->count();
        }
        
        return view('modulos-formativos.index', ['modulosFormativos' => $modulo, 'cantidad' => $cantidadModulos ?? $modulo->count()]);
    }

    public function show(int $id): View
    {
        // abort_unless(isset($this->modulosFormativos[$id]), 404);

        $modulo = ModuloFormativo::findOrFail($id);
        $ciclo = CicloFormativo::find($modulo->codigo_ciclo);

        return view('modulos-formativos.show', [
            'moduloFormativo' => $modulo,
            'id' => $modulo->id,
            'ciclo' => $ciclo
        ]);
    }

    public function create(): View
    {
        return view('modulos-formativos.create');
    }

    public function store(ModuloFormativoRequest $request)
    {
        $datos = $request->validated();
        
        return redirect()->route('modulos-formativos.index')->with('mensaje', "Módulo formativo «{$datos['nombre']}» creado.");
    }

    public function edit(int $id): View
    {
        // abort_unless(isset($this->modulosFormativos[$id]), 404);
        $modulo = ModuloFormativo::findOrFail($id);
        $ciclo = CicloFormativo::find($modulo->codigo_ciclo);

        return view('modulos-formativos.edit', [
            'moduloFormativo' => $modulo,
            'id' => $modulo->id,
            'ciclo' => $ciclo
        ]);
    }

    public function update(ModuloFormativoRequest $request, int $id)
    {
        // abort_unless(isset($this->modulosFormativos[$id]), 404);
        $modulo = ModuloFormativo::findOrFail($id);
        $modulo->nombre = $request->input('nombre')->validated();
        
        return redirect()->route('modulos-formativos.show', ['id' => $id])->with('mensaje', "Módulo formativo «{$modulo['nombre']}» actualizado.");
    }
}
