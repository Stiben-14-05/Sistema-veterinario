<?php

namespace App\Livewire\Propietario;

use App\Models\Cita;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class GestionCitas extends Component
{
    public ?int $mascota_id = null;
    public string $fecha = '';
    public string $hora = '';
    public string $motivo = '';

    protected function rules(): array
    {
        return [
            'mascota_id' => [
                'required',
                Rule::exists('mascotas', 'id')->where('user_id', Auth::id()),
            ],
            'fecha'  => ['required', 'date', 'after_or_equal:today'],
            'hora'   => ['required', 'date_format:H:i'],
            'motivo' => ['required', 'string', 'min:5', 'max:150'],
        ];
    }

    protected array $messages = [
        'mascota_id.required'  => 'Selecciona una de tus mascotas.',
        'mascota_id.exists'    => 'La mascota seleccionada no es válida.',
        'fecha.after_or_equal' => 'La fecha de la cita debe ser hoy o posterior.',
        'hora.date_format'     => 'El formato de la hora no es válido.',
        'motivo.min'           => 'Describe el motivo en al menos 5 caracteres.',
    ];

    public function agendarCita(): void
    {
        $this->validate();

        Cita::create([
            'user_id'    => Auth::id(),
            'mascota_id' => $this->mascota_id,
            'fecha'      => $this->fecha,
            'hora'       => $this->hora,
            'motivo'     => trim($this->motivo),
            'estado'     => 'Pendiente',
        ]);

        $this->reset(['mascota_id', 'fecha', 'hora', 'motivo']);
        session()->flash('success', 'Cita veterinaria programada correctamente.');
    }

    public function cancelarCita(int $citaId): void
    {
        $cita = Cita::where('id', $citaId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($cita->estado === 'Pendiente') {
            $cita->update(['estado' => 'Cancelada']);
            session()->flash('success', 'La cita fue cancelada.');
        }
    }

    public function render(): View
    {
        return view('livewire.propietario.gestion-citas', [
            'mascotas' => Auth::user()->mascotas()->orderBy('nombre')->get(),
            'citas'    => Cita::with('mascota')
                ->where('user_id', Auth::id())
                ->orderByDesc('fecha')
                ->orderByDesc('hora')
                ->get(),
        ]);
    }
}
?>

<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis Citas Veterinarias
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if (session()->has('success'))
            <div wire:transition class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Formulario para solicitar cita -->
        <div class="bg-white p-6 rounded-lg shadow-md border-t-4" style="border-color: var(--color-primary);">
            <h3 class="text-lg font-bold mb-4">Solicitar Nueva Cita</h3>

            <form wire:submit="agendarCita" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="mascota_id" class="block text-sm font-medium text-gray-700">Mascota</label>
                    <select id="mascota_id" wire:model="mascota_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">-- Seleccione mascota --</option>
                        @foreach ($mascotas as $m)
                            <option value="{{ $m->id }}">{{ $m->nombre }} ({{ $m->especie }})</option>
                        @endforeach
                    </select>
                    @error('mascota_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="fecha" class="block text-sm font-medium text-gray-700">Fecha</label>
                    <input id="fecha" type="date" min="{{ date('Y-m-d') }}" wire:model="fecha" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    @error('fecha') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="hora" class="block text-sm font-medium text-gray-700">Hora</label>
                    <input id="hora" type="time" wire:model="hora" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    @error('hora') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="motivo" class="block text-sm font-medium text-gray-700">Motivo de consulta</label>
                    <input id="motivo" type="text" wire:model="motivo" placeholder="Ej. Vacunación anual" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    @error('motivo') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2 text-right">
                    <button type="submit" class="btn-primary data-loading:opacity-50 data-loading:pointer-events-none">
                        <span class="in-data-loading:hidden">Programar Cita</span>
                        <span class="not-in-data-loading:hidden">Guardando...</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabla de citas programadas -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-bold mb-4">Historial de Citas</h3>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Mascota</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha y Hora</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Motivo</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        @forelse ($citas as $cita)
                            <tr wire:key="cita-{{ $cita->id }}" wire:transition>
                                <td class="px-4 py-3 font-semibold">{{ $cita->mascota->nombre }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($cita->hora)->format('H:i') }}
                                </td>
                                <td class="px-4 py-3">{{ $cita->motivo }}</td>
                                <td class="px-4 py-3">
                                    <span @class([
                                        'px-2 py-1 rounded text-xs font-semibold',
                                        'bg-yellow-100 text-yellow-800' => $cita->estado === 'Pendiente',
                                        'bg-green-100 text-green-800'   => $cita->estado === 'Atendida',
                                        'bg-red-100 text-red-800'       => $cita->estado === 'Cancelada',
                                    ])>
                                        {{ $cita->estado }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($cita->estado === 'Pendiente')
                                        <button
                                            wire:click="cancelarCita({{ $cita->id }})"
                                            wire:confirm="¿Estás seguro de que deseas cancelar esta cita?"
                                            class="text-red-600 hover:underline text-xs font-bold data-loading:opacity-50">
                                            Cancelar
                                        </button>
                                    @else
                                        <span class="text-gray-400 text-xs">Sin acciones</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-3 text-center text-gray-500">Aún no tienes citas registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>