<x-layouts::app title="Mis Citas Veterinarias">
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        
        <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
            Mis Citas Veterinarias
        </h2>

        @if (session('success'))
            <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Formulario para solicitar cita -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-lg shadow-md border-t-4 border-blue-900">
            <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Solicitar Nueva Cita</h3>

            <form action="{{ route('propietario.citas.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf

                <div>
                    <label for="mascota_id" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Mascota</label>
                    <select id="mascota_id" name="mascota_id" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white rounded-md shadow-sm px-3 py-2">
                        <option value="">-- Seleccione mascota --</option>
                        @foreach ($mascotas as $m)
                            <option value="{{ $m->id }}" {{ old('mascota_id') == $m->id ? 'selected' : '' }}>
                                {{ $m->nombre }} ({{ $m->especie }})
                            </option>
                        @endforeach
                    </select>
                    @error('mascota_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="fecha" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Fecha</label>
                    <input id="fecha" type="date" name="fecha" min="{{ date('Y-m-d') }}" value="{{ old('fecha') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white rounded-md shadow-sm px-3 py-2">
                    @error('fecha') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="hora" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Hora</label>
                    <input id="hora" type="time" name="hora" value="{{ old('hora') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white rounded-md shadow-sm px-3 py-2">
                    @error('hora') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="motivo" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Motivo de consulta</label>
                    <input id="motivo" type="text" name="motivo" value="{{ old('motivo') }}" placeholder="Ej. Vacunación anual" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white rounded-md shadow-sm px-3 py-2">
                    @error('motivo') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2 text-right">
                    <button type="submit" class="px-4 py-2 bg-blue-900 text-white rounded-md hover:bg-blue-800">
                        Programar Cita
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabla de citas programadas -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Historial de Citas</h3>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 dark:bg-zinc-800">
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
                            <tr>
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
                                        <form action="{{ route('propietario.citas.cancelar', $cita) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas cancelar esta cita?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-red-600 hover:underline text-xs font-bold">
                                                Cancelar
                                            </button>
                                        </form>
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
</x-layouts::app>