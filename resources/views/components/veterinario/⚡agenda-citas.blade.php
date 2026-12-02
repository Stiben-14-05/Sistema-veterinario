<?php


use App\Models\Cita;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;


new #[Layout('layouts.app')] class extends Component
{
 
    public function marcarAtendida(int $citaId): void
    {
        $cita = Cita::findOrFail($citaId);
        $cita->update(['estado' => 'Atendida']);
        session()->flash('success', 'Cita marcada como atendida.');
    }

   
    public function render()
    {
        $citas = Cita::with(['mascota', 'propietario'])
        ->orderBy('fecha')
        ->get();
        return $this->view ([
            'citas' => $citas,
        ]);
        

        
    }

    
};


?>

<div>
    {{-- People find pleasure in different ways. I find it in keeping my mind clear. - Marcus Aurelius --}}
</div>