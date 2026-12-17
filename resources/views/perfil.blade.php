<x-layout>
    @isset($id)
        <p>Perfil del usuario {{ $id }}</p>
    @else
        <p>Mi perfil</p>
    @endisset

    @if ($usuario)
        <p>{{ $usuario->name }}</p>

        <ul>
            @forelse ($usuario->modulosMatriculados as $modulo)
                <li>{{ $modulo->nombre }}</li>
            @empty
                <li>No tiene módulos matriculados.</li>
            @endforelse
        </ul>
    @else
        <p>No hay usuario identificado.</p>
    @endif
</x-layout>
