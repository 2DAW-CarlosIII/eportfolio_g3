@auth
    <span class="text-gray-600">{{ auth()->user()->name }}</span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="text-gray-600 hover:text-gray-900">Salir</button>
    </form>

    <a href="{{ route('familias-profesionales.index') }}">Familias profesionales</a>
    <a href="{{ route('modulos-formativos.index') }}">Módulos formativos</a>
    <a href="{{ route('ciclos-formativos.index') }}">Ciclos formativos</a>
    <a href="{{ route('evidencias.index') }}">Evidencias</a>
@endauth

@guest
    <a href="{{ route('login') }}">Entrar</a>
    <a href="{{ route('register') }}">Registrarse</a>
@endguest

