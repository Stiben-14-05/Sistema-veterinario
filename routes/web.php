<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UsuarioController;
use App\Livewire\Admin\GestionUsuarios;
use App\Livewire\Propietario\GestionCitas;
use App\Livewire\Propietario\GestionMascotas;
use App\Livewire\Veterinario\AgendaCitas;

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


Route::middleware(['auth', 'role:propietario'])->prefix('propietario')->name('propietario.')->group(function () {
    Route::livewire('/mascotas', 'propietario.gestion-mascotas')->name('mascotas');
    Route::livewire('/citas', 'propietario.gestion-citas')->name('citas');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/usuarios', 'admin.gestion-usuarios')->name('usuarios');
});




Route::middleware(['auth', 'role:veterinario'])->prefix('veterinario')->name('veterinario.')->group(function () {
    Route::livewire('/agenda', 'veterinario.gestion-citas')->name('agenda');
});



require __DIR__.'/settings.php';