<x-layout>
    <h1 class="mb-6 text-3xl font-bold">Modificar módulo formativo {{ $id }}</h1>

    <form action="{{ route('modulos-formativos.update', ['id' => $id]) }}"
          method="POST"
          class="max-w-md space-y-4 rounded-3xl border border-gray-200 bg-white p-8 shadow-sm">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>
                            <i class="bi bi-x-circle-fill mt-0.5" aria-hidden="true"></i>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label for="codigo_ciclo" class="mb-1 block text-sm font-medium text-gray-900">
                Código de ciclo
            </label>
            <input id="codigo_ciclo"
                   name="codigo_ciclo"
                   type="text"
                   value="{{ old('codigo_ciclo', $moduloFormativo->ciclo->codigo ?? '') }}"
                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">
        </div>

        <div>
            <label for="nombre" class="mb-1 block text-sm font-medium text-gray-900">
                Nombre
            </label>
            <input id="nombre"
                   name="nombre"
                   type="text"
                   value="{{ old('nombre', $moduloFormativo->nombre ?? $moduloFormativo['nombre'] ?? '') }}"
                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">
        </div>

        <div>
            <label for="codigo" class="mb-1 block text-sm font-medium text-gray-900">
                Código
            </label>
            <input id="codigo"
                   name="codigo"
                   type="text"
                   value="{{ old('codigo', $moduloFormativo->codigo ?? $moduloFormativo['codigo'] ?? '') }}"
                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">
        </div>

        <div>
            <label for="horas_totales" class="mb-1 block text-sm font-medium text-gray-900">
                Horas totales
            </label>
            <input id="horas_totales"
                   name="horas_totales"
                   type="number"
                   value="{{ old('horas_totales', $moduloFormativo->horas_totales ?? $moduloFormativo['horas_totales'] ?? '') }}"
                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">
        </div>

        <div>
            <label for="curso_escolar" class="mb-1 block text-sm font-medium text-gray-900">
                Curso escolar
            </label>
            <select id="curso_escolar"
                    name="curso_escolar"
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">
                <option value="">Selecciona un curso</option>
                <option value="PRIMERO" @selected(old('curso_escolar', $moduloFormativo->curso_escolar ?? $moduloFormativo['curso_escolar'] ?? '') == 'PRIMERO')>
                    PRIMERO
                </option>
                <option value="SEGUNDO" @selected(old('curso_escolar', $moduloFormativo->curso_escolar ?? $moduloFormativo['curso_escolar'] ?? '') == 'SEGUNDO')>
                    SEGUNDO
                </option>
            </select>
        </div>

        <div>
            <label for="centro" class="mb-1 block text-sm font-medium text-gray-900">
                Centro
            </label>
            <input id="centro"
                   name="centro"
                   type="text"
                   value="{{ old('centro', $moduloFormativo->centro ?? $moduloFormativo['centro'] ?? '') }}"
                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">
        </div>

        <div>
            <label for="descripcion" class="mb-1 block text-sm font-medium text-gray-900">
                Descripción
            </label>
            <textarea id="descripcion"
                      name="descripcion"
                      class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">{{ old('descripcion', $moduloFormativo->descripcion ?? $moduloFormativo['descripcion'] ?? '') }}</textarea>
        </div>

        <button type="submit"
                class="bg-[#cff245] px-4 py-2 text-black rounded-xl text-sm font-medium">
            Modificar módulo formativo
        </button>
    </form>
</x-layout>
