<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cita;


class AgendaController extends Controller
{
    public function index()
    {
        $citas = Cita::with(['mascota', 'propietario'])
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        return view('veterinario.agenda.index', compact('citas'));
    }

    public function marcarAtendida(Cita $cita)
    {
        if ($cita->estado === 'Pendiente') {
            $cita->update(['estado' => 'Atendida']);
            return redirect()
                ->route('veterinario.agenda.index')
                ->with('success', 'Cita marcada como atendida.');
        }

        return redirect()->route('veterinario.agenda.index');
    }
}
