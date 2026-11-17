<?php

use Livewire\Component;
use App\Models\Mascota;
use Illuminate\Support\Facades\Auth;


new #[Layout('layouts.app')] class extends Component
{
    public $nombre, $especie, $raza, $sexo, $fecha_nacimiento, $peso, $observaciones;

    protected $rules = [
        'nombre' => 'required|string|min:2|max:50',
        'especie' => 'required|string',
        'raza' => 'required|string|max:50',
        'sexo' => 'required|in:Macho,Hembra',
        'fecha_nacimiento' => 'required|date|before_or_equal:today',
        'peso' => 'required|numeric|min:0.1|max:150',
        'observaciones' => 'nullable|string|max:255',
    ];

    protected $messages = [
        'nombre.required' => 'El nombre de la mascota es obligatorio.',
        'especie.required' => 'Debe seleccionar una especie.',
        'sexo.required' => 'Debe indicar el sexo de la mascota.',
        'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
        'peso.numeric' => 'El peso debe ser un número válido.',
    ];

    public function registrarMascota()
    {
        $this->validate();

        Mascota::create([
            'user_id' => Auth::id(),
            'nombre' => $this->nombre,
            'especie' => $this->especie,
            'raza' => $this->raza,
            'sexo' => $this->sexo,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'peso' => $this->peso,
            'observaciones' => $this->observaciones,
        ]);

        $this->reset(['nombre', 'especie', 'raza', 'sexo', 'fecha_nacimiento', 'peso', 'observaciones']);

        session()->flash('success', '¡Mascota registrada exitosamente!');
    }

    public function render()
    {
        
        $mascotas = Auth::user()->mascotas()->latest()->get();

        return $this->view([
               'mascotas' => $mascotas,
        ]);
    }
};
?>

<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis Mascotas (Módulo Propietario)
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        
       
        @if (session()->has('success'))
            <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow">
                {{ session('success') }}
            </div>
        @endif

        
        <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-blue-900">
            <h3 class="text-lg font-bold mb-4 text-gray-800">Registrar Nueva Mascota</h3>
            
            <form wire:submit.prevent="registrarMascota" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-black-200">Nombre</label>
                    <input type="text" wire:model="nombre" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    @error('nombre') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-black-200">Especie</label>
                    <select wire:model="especie" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        <option value="">Seleccione...</option>
                        <option value="Perro">Perro</option>
                        <option value="Gato">Gato</option>
                        <option value="Ave">Ave</option>
                        <option value="Otro">Otro</option>
                    </select>
                    @error('especie') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-black-200">Raza</label>
                    <input type="text" wire:model="raza" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    @error('raza') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-black-200">Sexo</label>
                    <select wire:model="sexo" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        <option value="">Seleccione...</option>
                        <option value="Macho">Macho</option>
                        <option value="Hembra">Hembra</option>
                    </select>
                    @error('sexo') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-black-200">Fecha de Nacimiento</label>
                    <input type="date" wire:model="fecha_nacimiento" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    @error('fecha_nacimiento') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-black-200">Peso (kg)</label>
                    <input type="number" step="0.1" wire:model="peso" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    @error('peso') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-black-200">Observaciones / Alergias</label>
                    <textarea wire:model="observaciones" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white"></textarea>
                    @error('observaciones') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2 text-right">
                    <button type="submit" class="btn-primary">
                        Guardar Mascota
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-bold mb-4 text-gray-800">Listado de Mascotas Registradas</h3>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Especie / Raza</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Sexo</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">F. Nacimiento</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Peso</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Observaciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    @forelse($mascotas as $m)
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $m->nombre }}</td>
                            <td class="px-4 py-3">{{ $m->especie }} - {{ $m->raza }}</td>
                            <td class="px-4 py-3">{{ $m->sexo }}</td>
                            <td class="px-4 py-3">{{ $m->fecha_nacimiento }}</td>
                            <td class="px-4 py-3">{{ $m->peso }} kg</td>
                            <td class="px-4 py-3 text-gray-600">{{ $m->observaciones ?? 'Sin observaciones' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-center text-gray-500">No tienes mascotas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>