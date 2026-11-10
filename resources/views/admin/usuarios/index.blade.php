<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-var-text leading-tight">
            Gestión de Usuarios (Administración)
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('admin.usuarios.create') }}" class="btn-primary mb-4 inline-block">Registrar Usuario</a>
                
                <table class="min-w-full divide-y divide-gray-200 mt-4">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left">ID</th>
                            <th class="px-6 py-3 text-left">Nombre</th>
                            <th class="px-6 py-3 text-left">Correo</th>
                            <th class="px-6 py-3 text-left">Rol</th>
                            <th class="px-6 py-3 text-left">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $usuario)
                            <tr>
                                <td class="px-6 py-4">{{ $usuario['id'] }}</td>
                                <td class="px-6 py-4">{{ $usuario['nombre'] }}</td>
                                <td class="px-6 py-4">{{ $usuario['correo'] }}</td>
                                <td class="px-6 py-4">{{ $usuario['rol'] }}</td>
                                <td class="px-6 py-4">{{ $usuario['estado'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>