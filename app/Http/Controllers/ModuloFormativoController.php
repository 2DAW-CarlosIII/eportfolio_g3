<?php

namespace App\Http\Controllers;

use App\Http\Requests\ModuloFormativoRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\ModuloFormativo;
use App\Models\CicloFormativo;

class ModuloFormativoController extends Controller
{
    public function index(): View
    {
        $modulo = ModuloFormativo::all();

        return view('modulos-formativos.index', ['modulosFormativos' => $modulo]);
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
        abort_unless(isset($this->modulosFormativos[$id]), 404);

        return view('modulos-formativos.edit', [
            'moduloFormativo' => $this->modulosFormativos[$id],
            'id' => $id,
        ]);
    }

    public function update(ModuloFormativoRequest $request, int $id)
    {
        abort_unless(isset($this->modulosFormativos[$id]), 404);
        $datos = $request->validated();
        
        return redirect()->route('modulos-formativos.show', ['id' => $id])->with('mensaje', "Módulo formativo «{$datos['nombre']}» actualizado.");
    }
}
