<x-layouts::app title="Mis Mascotas">
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
                Mis Mascotas (Módulo Propietario)
            </h2>
        </div>

        @if (session('success'))
            <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white dark:bg-zinc-900 p-6 rounded-lg shadow-md border-t-4 border-blue-900">
            <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Registrar Nueva Mascota</h3>
            
            <form action="{{ route('propietario.mascotas.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nombre</label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    @error('nombre') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Especie</label>
                    <select name="especie" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        <option value="">Seleccione...</option>
                        <option value="Perro" {{ old('especie') == 'Perro' ? 'selected' : '' }}>Perro</option>
                        <option value="Gato" {{ old('especie') == 'Gato' ? 'selected' : '' }}>Gato</option>
                        <option value="Ave" {{ old('especie') == 'Ave' ? 'selected' : '' }}>Ave</option>
                        <option value="Otro" {{ old('especie') == 'Otro' ? 'selected' : '' }}>Otro</option>
                    </select>
                    @error('especie') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Raza</label>
                    <input type="text" name="raza" value="{{ old('raza') }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    @error('raza') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Sexo</label>
                    <select name="sexo" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        <option value="">Seleccione...</option>
                        <option value="Macho" {{ old('sexo') == 'Macho' ? 'selected' : '' }}>Macho</option>
                        <option value="Hembra" {{ old('sexo') == 'Hembra' ? 'selected' : '' }}>Hembra</option>
                    </select>
                    @error('sexo') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Fecha de Nacimiento</label>
                    <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    @error('fecha_nacimiento') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Peso (kg)</label>
                    <input type="number" step="0.1" name="peso" value="{{ old('peso') }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    @error('peso') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Observaciones / Alergias</label>
                    <textarea name="observaciones" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white">{{ old('observaciones') }}</textarea>
                    @error('observaciones') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2 text-right">
                    <button type="submit" class="px-4 py-2 bg-blue-900 text-white rounded-md hover:bg-blue-800">
                        Guardar Mascota
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Listado de Mascotas Registradas</h3>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 dark:bg-zinc-800">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Especie / Raza</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Sexo</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">F. Nacimiento</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Peso</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Observaciones</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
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
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('propietario.mascotas.destroy', $m) }}" method="POST" onsubmit="return confirm('¿Eliminar esta mascota?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-xs font-semibold">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-3 text-center text-gray-500">No tienes mascotas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-layouts::app>