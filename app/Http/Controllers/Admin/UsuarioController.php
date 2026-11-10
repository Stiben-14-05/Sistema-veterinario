<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
       $usuarios = [
            ['id' => 1, 'nombre' => 'Jherark Admin', 'correo' => 'admin@veterinaria.com', 'rol' => 'Administrador', 'estado' => 'Activo'],
            ['id' => 2, 'nombre' => 'Dra. Gaby Gn', 'correo' => 'vet@veterinaria.com', 'rol' => 'Veterinario', 'estado' => 'Activo'],
            ['id' => 3, 'nombre' => 'Stibhen Verde', 'correo' => 'cliente@veterinaria.com', 'rol' => 'Propietario', 'estado' => 'Inactivo'],
        ];

        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('admin.usuarios.create');
    }
}
