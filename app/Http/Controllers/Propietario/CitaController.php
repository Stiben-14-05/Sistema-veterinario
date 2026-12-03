<?php

namespace App\Http\Controllers\Propietario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cita;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;


class CitaController extends Controller
{
    public function index()
    {
        $mascotas = Auth::user()->mascotas()->orderBy('nombre')->get();
        $citas = Cita::with('mascota')
            ->where('user_id', Auth::id())
            ->orderByDesc('fecha')
            ->orderByDesc('hora')
            ->get();

        return view('propietario.citas.index', compact('mascotas', 'citas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mascota_id' => [
                'required',
                Rule::exists('mascotas', 'id')->where('user_id', Auth::id()),
            ],
            'fecha'  => ['required', 'date', 'after_or_equal:today'],
            'hora'   => ['required', 'date_format:H:i'],
            'motivo' => ['required', 'string', 'min:5', 'max:150'],
        ], [
            'mascota_id.required'  => 'Selecciona una de tus mascotas.',
            'mascota_id.exists'    => 'La mascota seleccionada no es válida.',
            'fecha.after_or_equal' => 'La fecha de la cita debe ser hoy o posterior.',
            'hora.date_format'     => 'El formato de la hora no es válido.',
            'motivo.min'           => 'Describe el motivo en al menos 5 caracteres.',
        ]);

         $citaOcupada = Cita::where('fecha', $request->fecha)
        ->where('hora', $request->hora)
        ->where('estado', '!=', 'Cancelada') // Permite reutilizar el horario si la anterior se canceló
        ->exists();

            if ($citaOcupada) {
                return back()
                    ->withErrors(['hora' => 'Este horario ya está reservado por otro paciente. Por favor, elige otra hora.'])
                    ->withInput();
            }


        Cita::create([
            'user_id'    => Auth::id(),
            'mascota_id' => $validated['mascota_id'],
            'fecha'      => $validated['fecha'],
            'hora'       => $validated['hora'],
            'motivo'     => trim($validated['motivo']),
            'estado'     => 'Pendiente',
        ]);

        return redirect()
            ->route('propietario.citas.index')
            ->with('success', 'Cita veterinaria programada correctamente.');
    }

    public function cancelar(Cita $cita)
    {
        if ($cita->user_id !== Auth::id()) {
            abort(403);
        }

        if ($cita->estado === 'Pendiente') {
            $cita->update(['estado' => 'Cancelada']);
            return redirect()
                ->route('propietario.citas.index')
                ->with('success', 'La cita fue cancelada.');
        }

        return redirect()->route('propietario.citas.index');
    }
}
