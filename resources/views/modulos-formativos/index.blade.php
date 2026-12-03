<x-layout titulo="Módulos formativos">
    @auth
        <a href="{{ route('modulos-formativos.create') }}">
            <button >Añadir módulo formativo</button>
        </a>
    @endauth 
    
    @guest
        <ul class="grid gap-3 sm:grid-cols-2">
        @forelse ($modulosFormativos as $id => $moduloFormativo)
            <x-tarjeta-lista-modulo-formativo :moduloFormativo="$moduloFormativo" :id="$id" />
        @empty
            <li>Todavía no hay Módulos formativos.</li>
        @endforelse
        </ul>
    @endguest
    
</x-layout>
