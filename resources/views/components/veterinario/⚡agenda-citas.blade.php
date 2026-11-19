<?php

namespace App\Livewire\Veterinario;

use App\Models\Cita;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class AgendaCitas extends Component
{
 
    public function marcarAtendida(int $citaId): void
    {
        $cita = Cita::findOrFail($citaId);
        $cita->update(['estado' => 'Atendida']);
        session()->flash('success', 'Cita marcada como atendida.');
    }

   
    public function render(): View
    {
        $citas = Cita::with(['mascota', 'propietario'])->orderBy('fecha')->get();
        return view('livewire.veterinario.agenda-citas', compact('citas'));
    }
}
?>

<div>
    {{-- People find pleasure in different ways. I find it in keeping my mind clear. - Marcus Aurelius --}}
</div>