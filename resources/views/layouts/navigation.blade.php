<nav class="bg-white border-b border-gray-100">
    @guest
        <a href="{{ route('login') }}" class="text-sm text-gray-700">Iniciar Sesión</a>
        <a href="{{ route('register') }}" class="ml-4 text-sm text-gray-700">Registrarse</a>
    @endguest

    @auth
        <a href="{{ route('dashboard') }}" class="text-sm font-bold">Dashboard</a>

        @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.usuarios.index') }}" class="ml-4 text-sm text-blue-600">Gestión de Usuarios</a>
        @endif

        @if(Auth::user()->role === 'propietario')
            <a href="{{ route('propietario.mascotas.index') }}" class="ml-4 text-sm text-green-600">Mis Mascotas</a>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="inline ml-4">
            @csrf
            <button type="submit" class="text-sm text-red-600">Cerrar Sesión</button>
        </form>
    @endauth
</nav>