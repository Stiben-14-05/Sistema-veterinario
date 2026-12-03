<x-layouts::app title="Editar Usuario">
    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
                Editar Usuario: {{ $usuario->name }}
            </h2>
            <a href="{{ route('admin.usuarios.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-zinc-700 text-gray-800 dark:text-white rounded-md hover:bg-gray-300 dark:hover:bg-zinc-600 text-sm font-semibold">
                ← Volver
            </a>
        </div>

        @if ($errors->any())
            <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white dark:bg-zinc-900 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $usuario->name) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white shadow-sm focus:border-blue-900 focus:ring-blue-900 sm:text-sm p-2 border">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Correo electrónico</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $usuario->email) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white shadow-sm focus:border-blue-900 focus:ring-blue-900 sm:text-sm p-2 border">
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Rol</label>
                    <select name="role" id="role" required
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white shadow-sm focus:border-blue-900 focus:ring-blue-900 sm:text-sm p-2 border">
                        <option value="admin" {{ old('role', $usuario->role) === 'admin' ? 'selected' : '' }}>Administrador</option>
                        <option value="veterinario" {{ old('role', $usuario->role) === 'veterinario' ? 'selected' : '' }}>Veterinario</option>
                        <option value="propietario" {{ old('role', $usuario->role) === 'propietario' ? 'selected' : '' }}>Propietario</option>
                    </select>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Nueva Contraseña <span class="text-xs text-gray-500 font-normal">(dejar en blanco para mantener la actual)</span>
                    </label>
                    <input type="password" name="password" id="password"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white shadow-sm focus:border-blue-900 focus:ring-blue-900 sm:text-sm p-2 border">
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="px-4 py-2 bg-blue-900 text-white rounded-md hover:bg-blue-800 text-sm font-semibold">
                        Actualizar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
