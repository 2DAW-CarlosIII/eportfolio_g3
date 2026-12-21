@props(['moduloFormativo', 'id'])

<li>
    <a href="{{ route('modulos-formativos.show', ['id' => $id]) }}"
       class="flex h-full flex-col justify-between rounded-3xl border border-gray-200 bg-white p-8 shadow-sm transition hover:shadow-md">
        <div>
            <h2 class="mb-3 text-2xl font-semibold leading-8 tracking-tight text-gray-900">
                {{ $moduloFormativo->nombre }}
            </h2>

            <dl class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2">
                <div class="flex items-center gap-2">
                    <dt class="text-sm font-medium text-gray-500"><strong>Código</strong></dt>
                    <dd class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800 ring-1 ring-inset ring-gray-500/10">
                        {{ $moduloFormativo->codigo }}
                    </dd>
                </div>

                <div class="flex items-center gap-2">
                    <dt class="text-sm font-medium text-gray-500"><strong>Código Ciclo Formativo</strong></dt>
                    <dd class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 ring-1 ring-inset ring-blue-600/20">
                        {{ $moduloFormativo->ciclo->codigo }}
                    </dd>
                </div>
            </dl>
        </div>

        <span class="mt-6 inline-flex items-center text-sm font-medium text-gray-900">
            Detalle
            <svg class="ms-1.5 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                 width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4"/>
            </svg>
        </span>
    </a>
</li>
