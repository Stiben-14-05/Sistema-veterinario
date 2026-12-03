<?php

namespace App\Http\Controllers\Propietario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mascota;
use Illuminate\Support\Facades\Auth;




class MascotaController extends Controller
{
    public function index()
    {
        $mascotas = Auth::user()->mascotas()->latest()->get();

        return view('propietario.mascotas.index', compact('mascotas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|min:2|max:50',
            'especie' => 'required|string',
            'raza' => 'required|string|max:50',
            'sexo' => 'required|in:Macho,Hembra',
            'fecha_nacimiento' => 'required|date|before_or_equal:today',
            'peso' => 'required|numeric|min:0.1|max:150',
            'observaciones' => 'nullable|string|max:255',
        ], [
            'nombre.required' => 'El nombre de la mascota es obligatorio.',
            'especie.required' => 'Debe seleccionar una especie.',
            'sexo.required' => 'Debe indicar el sexo de la mascota.',
            'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
            'peso.numeric' => 'El peso debe ser un número válido.',
        ]);

        Mascota::create([
            'user_id' => Auth::id(),
            ...$validated,
        ]);

        return redirect()
            ->route('propietario.mascotas.index')
            ->with('success', '¡Mascota registrada exitosamente!');
    }

    public function destroy(Mascota $mascota)
    {
        if ($mascota->user_id !== Auth::id()) {
            abort(403);
        }

        $mascota->delete();

        return redirect()
            ->route('propietario.mascotas.index')
            ->with('success', 'Mascota eliminada correctamente.');
    }
}
