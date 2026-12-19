<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CicloFormativoRequest;
use App\Models\CicloFormativo;
use App\Models\FamiliaProfesional;

class CicloFormativoController extends Controller
{
    public function index(Request $request){
        $ciclos= CicloFormativo::with('familia')->get();
        if ($request->has('grado')) {
            $grado = $request->input('grado');
            $ciclos = CicloFormativo::with('familia')->where('grado', $grado)->get();
            $Cantidad = $ciclos->count();
        }
        
        return view('ciclos-formativos.index', ['ciclos' => $ciclos, 'Cantidad' => $Cantidad ?? $ciclos->count()]);
    }
    public function show($id){
        $ciclo = CicloFormativo::with(['familia', 'modulos'])->findOrFail($id);
        return view('ciclos-formativos.show', ['ciclo' => $ciclo, 'id' => $id]);
    }
    public function create(){
        return view('ciclos-formativos.create');
    }
    public function edit($id){
        $ciclo = CicloFormativo::with('familia')->findOrFail($id);
        return view('ciclos-formativos.edit', ['id' => $id, 'ciclo' => $ciclo]);
    }
    public function store(CicloFormativoRequest $request){
        $nombre = $request->input('nombre');
        return redirect()->route('ciclos-formativos.index')->with('mensaje', 'Ciclo formativo «' . $nombre . '» creado.');
    }
    public function update(CicloFormativoRequest $request, $id){
        $ciclo = CicloFormativo::findorFail($id);
        $ciclo->nombre = $request->input('nombre');
        return redirect()->route('ciclos-formativos.show', ['id' => $id])->with('mensaje', 'Ciclo formativo «' . $ciclo['nombre'] . '» actualizado.');
    }
}
