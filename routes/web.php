<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Propietario\MascotaController;
use App\Http\Controllers\Propietario\CitaController;
use App\Http\Controllers\Veterinario\AgendaController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('usuarios', UsuarioController::class);
});


Route::middleware(['auth', 'role:propietario'])->prefix('propietario')->name('propietario.')->group(function () {
    Route::get('/mascotas', [MascotaController::class, 'index'])->name('mascotas.index');
    Route::post('/mascotas', [MascotaController::class, 'store'])->name('mascotas.store');
    Route::delete('/mascotas/{mascota}', [MascotaController::class, 'destroy'])->name('mascotas.destroy');

    Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');
    Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');
    Route::patch('/citas/{cita}/cancelar', [CitaController::class, 'cancelar'])->name('citas.cancelar');
});



Route::middleware(['auth', 'role:veterinario'])->prefix('veterinario')->name('veterinario.')->group(function () {
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
    Route::patch('/agenda/{cita}/atender', [AgendaController::class, 'marcarAtendida'])->name('agenda.atender');
});



require __DIR__.'/settings.php';