<x-layouts::app title="Agenda de Citas - Veterinario">
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
            Agenda Médica de Citas (Módulo Veterinario)
        </h2>

        @if (session('success'))
            <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white dark:bg-zinc-900 p-6 rounded-lg shadow-md border-t-4 border-emerald-700">
            <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Citas Programadas</h3>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 dark:bg-zinc-800">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha / Hora</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Paciente (Mascota)</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Propietario</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Motivo</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        @forelse ($citas as $cita)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap font-medium">
                                    {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($cita->hora)->format('H:i') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-semibold">{{ $cita->mascota->nombre }}</span>
                                    <span class="text-xs text-gray-500">({{ $cita->mascota->especie }})</span>
                                </td>
                                <td class="px-4 py-3">{{ $cita->propietario->name ?? 'N/A' }}</td>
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
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    @if ($cita->estado === 'Pendiente')
                                        <form action="{{ route('veterinario.agenda.atender', $cita) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1 bg-emerald-600 text-white rounded text-xs font-semibold hover:bg-emerald-700">
                                                Marcar como atendida
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-xs">Completada</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-3 text-center text-gray-500">No hay citas registradas en la agenda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts::app>