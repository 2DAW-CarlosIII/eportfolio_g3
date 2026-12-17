<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PerfilController extends Controller
{
    public function __invoke(?int $id = null)
    {
        if ($id !== null) {
            $usuario = User::with('modulosMatriculados')->findOrFail($id);
        } else {
            $authUser = Auth::user();
            $usuario = $authUser
                ? User::with('modulosMatriculados')->findOrFail($authUser->id)
                : null;
        }

        return view('perfil', [
            'id' => $id,
            'usuario' => $usuario,
        ]);
    }
}
