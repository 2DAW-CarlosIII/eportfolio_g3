@props(['modulosFormativos', 'cicloCodigo'])

<div class="bg-neutral-primary-soft block border border-default rounded-base shadow-xs">
    <h2 class="text-2xl font-semibold">
        <a href="{{ route('modulos-formativos.show', $modulosFormativos->id) }}"> {{ $modulosFormativos->nombre }}</a>
    </h2>
    <p><strong>Código</strong> {{ $modulosFormativos->codigo }}</p>
    <p><strong>Código Ciclo Formativo</strong> {{ $cicloCodigo }}</p>
    <p><strong>Horas Totales</strong> {{ $modulosFormativos->horas_totales }}</p>
    <p><strong>Curso Escolar</strong> {{ $modulosFormativos->curso_escolar }}</p>
    <p><strong>Centro</strong> {{ $modulosFormativos->centro }}</p>
    <p><strong>Descripción</strong> {{ $modulosFormativos->descripcion }}</p>
    <div class="mt-6 flex flex-wrap gap-3 ">
        <a href="{{ route('modulos-formativos.index') }}" class="inline-flex items-center justify-center bg-[#cff245] px-4 py-2 text-black rounded-xl">
            Volver al listado
        </a>

        @auth
            <a href="{{ route('modulos-formativos.edit', $modulosFormativos->id) }}" class="inline-flex items-center justify-center bg-[#cff245] px-4 py-2 text-black rounded-xl">
                Editar Módulo Formativo
            </a>
        @endauth
    </div>
</div>