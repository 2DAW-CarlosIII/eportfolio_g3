<?php

namespace App\Http\Controllers;

use App\Http\Requests\ModuloFormativoRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\CicloFormativo;
use App\Models\ModuloFormativo;

class ModuloFormativoController extends Controller
{
    public function index(): View
    {
        $modulosFormativos = ModuloFormativo::with('ciclo')->get();
        if (request()->has('curso')) {
            $curso = request()->input('curso');
            $modulosFormativos = ModuloFormativo::with('ciclo')->where('curso_escolar', $curso)->get();
        }
        
        return view('modulos-formativos.index', ['modulosFormativos' => $modulosFormativos]);
    }

    public function show(int $id): View
    {
        $moduloFormativo = ModuloFormativo::with(['ciclo', 'docente'])->findOrFail($id);
        // $cicloCodigo = CicloFormativo::find($moduloFormativo->ciclo_formativo_id)?->codigo;
        return view('modulos-formativos.show', [
            'moduloFormativo' => $moduloFormativo,
            'id' => $id, 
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
        $moduloFormativo = ModuloFormativo::with(['ciclo', 'docente'])->findOrFail($id);
        // $cicloCodigo = CicloFormativo::find($moduloFormativo->ciclo_formativo_id)?->codigo;
        return view('modulos-formativos.edit', [
            'moduloFormativo' => $moduloFormativo,
            'id' => $id,
        ]);
    }

    public function update(ModuloFormativoRequest $request, int $id): RedirectResponse
    {
        $moduloFormativo = ModuloFormativo::with(['ciclo', 'docente'])->findOrFail($id);
        $datos = $request->validated();
        
        return redirect()->route('modulos-formativos.show', ['id' => $id])->with('mensaje', "Módulo formativo «{$datos['nombre']}» actualizado.");
    }
    
}
