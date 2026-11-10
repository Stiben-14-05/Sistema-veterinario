<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Usuario
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <form action="#" method="POST">
                    @csrf {{-- Protección CSRF obligatoria --}}

                    <div class="mb-4">
                        <label for="nombre" class="block text-sm font-medium">Nombre Completo</label>
                        <input type="text" name="nombre" id="nombre" class="mt-1 block w-full border-gray-300 rounded-md">
                        @error('nombre')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="correo" class="block text-sm font-medium">Correo Electrónico</label>
                        <input type="email" name="correo" id="correo" class="mt-1 block w-full border-gray-300 rounded-md">
                        @error('correo')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="rol" class="block text-sm font-medium">Rol</label>
                        <select name="rol" id="rol" class="mt-1 block w-full border-gray-300 rounded-md">
                            <option value="admin">Administrador</option>
                            <option value="veterinario">Veterinario</option>
                            <option value="propietario">Propietario</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-primary">Guardar Usuario</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>