@props(['moduloFormativo', 'id'])

<div class="flex h-full flex-col justify-between rounded-3xl border border-gray-200 bg-white p-8 shadow-sm transition hover:shadow-md">
    <div>
        <h2 class="text-2xl font-semibold leading-8 tracking-tight text-gray-900">
            <a href="{{ route('modulos-formativos.show', $id) }}">
                {{ $moduloFormativo->nombre }}
            </a>
        </h2>

        <dl class="mt-4 space-y-3">
            <div class="flex items-center gap-2">
                <dt class="text-sm font-medium text-gray-500">Código</dt>
                <dd class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800 ring-1 ring-inset ring-gray-500/10">
                    {{ $moduloFormativo->codigo }}
                </dd>
            </div>

            <div class="flex items-center gap-2">
                <dt class="text-sm font-medium text-gray-500">Código Ciclo Formativo</dt>
                <dd class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 ring-1 ring-inset ring-blue-600/20">
                    {{ $moduloFormativo->ciclo->codigo }}
                </dd>
            </div>

            <div class="flex items-center gap-2">
                <dt class="text-sm font-medium text-gray-500">Nombre Ciclo Formativo</dt>
                <dd class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 ring-1 ring-inset ring-blue-600/20">
                    {{ $moduloFormativo->ciclo->nombre }}
                </dd>
            </div>

            <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                <div class="flex items-center gap-2">
                    <dt class="text-sm font-medium text-gray-500">Horas Totales</dt>
                    <dd class="text-sm text-gray-700">{{ $moduloFormativo->horas_totales }}</dd>
                </div>

                <div class="flex items-center gap-2">
                    <dt class="text-sm font-medium text-gray-500">Curso Escolar</dt>
                    <dd class="text-sm text-gray-700">{{ $moduloFormativo->curso_escolar }}</dd>
                </div>

                <div class="flex items-center gap-2">
                    <dt class="text-sm font-medium text-gray-500">Centro</dt>
                    <dd class="text-sm text-gray-700">{{ $moduloFormativo->centro }}</dd>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <dt class="text-sm font-medium text-gray-500">Nombre Ciclo Formativo</dt>
                <dd class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 ring-1 ring-inset ring-blue-600/20">
                    {{ $moduloFormativo->docente->name ?? 'Sin docente asignado' }}
                </dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Descripción</dt>
                <dd class="mt-1 text-sm text-gray-700">{{ $moduloFormativo->descripcion }}</dd>
            </div>
        </dl>
    </div>

    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('modulos-formativos.index') }}"
           class="inline-flex items-center justify-center rounded-xl bg-[#cff245] px-4 py-2 text-black">
            Volver al listado
        </a>

        @auth
            <a href="{{ route('modulos-formativos.edit', $moduloFormativo->id) }}"
               class="inline-flex items-center justify-center rounded-xl bg-[#cff245] px-4 py-2 text-black">
                Editar
            </a>
        @endauth
    </div>
</div>
