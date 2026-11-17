<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UsuarioController;
//use App\Http\Controllers\Propietario\MascotaController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/crear', [UsuarioController::class, 'create'])->name('usuarios.create');
});

/*Route::middleware(['auth', 'role:propietario'])->prefix('propietario')->name('propietario.')->group(function () {
    Route::get('/mascotas', [MascotaController::class, 'index'])->name('mascotas.index');
    Route::get('/mascotas/crear', [MascotaController::class, 'create'])->name('mascotas.create');
});*/ 

Route::middleware(['auth', 'role:propietario'])->prefix('propietario')->name('propietario.')->group(function () {
    Route::livewire('/mascotas', 'propietario.gestion-mascotas')->name('mascotas');
});


require __DIR__.'/settings.php';