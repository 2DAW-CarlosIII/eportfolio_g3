<x-layout titulo="Módulos formativos">
    <div class="flex items-center justify-end gap-2">
        <p class="bg-[#cff245] px-4 py-2 text-black rounded-xl text-sm font-medium">{{ $cantidad ?? 0 }}</p>
        <p class="bg-[#cff245] px-4 py-2 text-black rounded-xl text-sm font-medium">{{ $modulosFormativos->sum('horas_totales') }}</p>
    </div>
    
    @auth
        <div class="flex items-center justify-end gap-2">
            <p class="bg-[#cff245] px-4 py-2 text-black rounded-xl text-sm font-medium">{{ $cantidad ?? 0 }}</p>
            <p class="bg-[#cff245] px-4 py-2 text-black rounded-xl text-sm font-medium">{{ $modulosFormativos->sum('horas_totales') }}</p>
            <a href="{{ route('modulos-formativos.create') }}" class="bg-[#cff245] px-4 py-2 text-black rounded-xl text-sm font-medium">Añadir ciclo formativo</a>
        </div>
        
    @endauth
    
    <ul class="grid gap-3 sm:grid-cols-2">
    @forelse ($modulosFormativos as $id => $moduloFormativo)
        <x-tarjeta-lista-modulo-formativo :moduloFormativo="$moduloFormativo" :id="$id" />
    @empty
        <li>Todavía no hay Módulos formativos.</li>
    @endforelse
    </ul>
</x-layout>
