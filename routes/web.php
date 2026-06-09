<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RutasController;
use Illuminate\Support\Facades\Route;

/* Route::get('/', function () {
    return view('welcome');
}); */
Route::get('/', [RutasController::class, 'inicio'])->name('index');

Route::get('/carlos-admin', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/usuarios', [RegisteredUserController::class, 'index'])->name('usuarios.index');
    Route::get('/Registrar-nuevo-Usuario', [RegisteredUserController::class, 'create'])->name('register.user');
    Route::post('/Registrar', [RegisteredUserController::class, 'store'])->name('store.user');
    Route::get('/Editar-Usuario/{id}', [ProfileController::class, 'edit'])->name('edit.user');
    Route::put('/Actualizar-Usuario/{id}', [ProfileController::class, 'update'])->name('update.user');
    Route::delete('/Eliminar-Usuario/{id}', [ProfileController::class, 'destroy'])->name('destroy.user');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('eventos', EventoController::class)->middleware('auth')->names('eventos');

Route::get('Nuestros-Talleres', [RutasController::class, 'talleres'])->name('talleres');
Route::get('Nosotros', [RutasController::class, 'nosotros'])->name('nosotros');
Route::get('Contáctenos', [RutasController::class, 'contacto'])->name('contacto');
Route::get('Testimonios', [RutasController::class, 'testimonios'])->name('testimonios');

require __DIR__.'/auth.php';
