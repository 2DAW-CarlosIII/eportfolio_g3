@props(['moduloFormativo'])

<div class="bg-neutral-primary-soft block border border-default rounded-base shadow-xs">
    <h2 class="text-2xl font-semibold">
        <a href="{{ route('modulos-formativos.show', $moduloFormativo->id) }}"> {{ $moduloFormativo['nombre'] }}</a>
    </h2>
    <p><strong>Código</strong> {{ $moduloFormativo['codigo'] }}</p>
    <p><strong>Código Ciclo Formativo</strong> {{ $moduloFormativo['ciclo_formativo_id'] }}</p>
    <p><strong>Horas Totales</strong> {{ $moduloFormativo['horas_totales'] }}</p>
    <p><strong>Curso Escolar</strong> {{ $moduloFormativo['curso_escolar'] }}</p>
    <p><strong>Centro</strong> {{ $moduloFormativo['centro'] }}</p>
    <p><strong>Descripción</strong> {{ $moduloFormativo['descripcion'] }}</p>
    <div class="mt-6 flex flex-wrap gap-3 ">
        <a href="{{ route('modulos-formativos.index') }}" class="inline-flex items-center justify-center bg-[#cff245] px-4 py-2 text-black rounded-xl">
            Volver al listado
        </a>

        @auth
            <a href="{{ route('modulos-formativos.edit', $moduloFormativo->id) }}" class="inline-flex items-center justify-center bg-[#cff245] px-4 py-2 text-black rounded-xl">
                Editar
            </a>
        @endauth
    </div>
</div>