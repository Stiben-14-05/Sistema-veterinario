<?php

namespace App\Http\Controllers\Propietario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    public function index()
    {
        $mascotas = [
            ['id' => 1, 'nombre' => 'Max', 'especie' => 'Perro', 'raza' => 'Labrador', 'sexo' => 'Macho'],
            ['id' => 2, 'nombre' => 'Luna', 'especie' => 'Gato', 'raza' => 'Siames', 'sexo' => 'Hembra'],
        ];

        return view('propietario.mascotas.index', compact('mascotas'));
    }

    public function create()
    {
        return view('propietario.mascotas.create');
    }
}
