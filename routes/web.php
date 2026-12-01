<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PerfilController;
 
Route::get('/', HomeController::class);

require __DIR__ . '/modulos-formativos.php';

require __DIR__ . '/evidencias.php';

Route::get('/perfil/{id?}', PerfilController::class)->name('perfil')->whereNumber('id');


Route::get('/', function () {
    return view('welcome');
});

Route::get('/acerca', function (){
     return [
        'aplicacion' => config('app.name'),
        'centro' => config('eportfolio.centro')];
 })->name('acerca');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/pruebas', function () {
    return view('pruebas');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/familias-profesionales.php';

require __DIR__.'/ciclos-formativos.php';
 
Route::get('/prueba-mensaje', function(){
    return redirect()->route('evidencias.index')->with('mensaje', 'Esto es un mensaje de prueba');
});

require __DIR__.'/auth.php';
