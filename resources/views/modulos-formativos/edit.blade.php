<x-layout>
    <h1>Modificar módulo formativo {{ $modulosFormativos->id }}</h1>
    <p>{{ $modulosFormativos->nombre }}</p>

    <form action="{{ route('modulos-formativos.update', $modulosFormativos->id) }}" method="POST">
        @csrf
        @method('PUT')
        // campo de codigo de ciclo
        <label for="codigo_ciclo" class="block font-semibold"></label>
        <input type="text" name="codigo_ciclo" id="nomcodigo_ciclobre" value="{{ old('codigo_ciclo', $cicloCodigo) }}"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('codigo_ciclo')])>
        @error('codigo_ciclo')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        // campo de nombre
        <label for="nombre" class="block font-semibold">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $modulosFormativos->nombre) }}"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('nombre')])>
        @error('nombre')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        // campo de codigo del modulo
        <label for="codigo" class="block font-semibold"></label>
        <input type="text" name="codigo" id="codigo" value="{{ old('codigo', $modulosFormativos->codigo) }}"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('codigo')])>
        @error('codigo')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        // campo de horas totales que tiene modulo
        <label for="horas_totales" class="block font-semibold"></label>
        <input type="number" name="horas_totales" id="horas_totales" value="{{ old('horas_totales', $modulosFormativos->horas_totales) }}"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('horas_totales')])>
        @error('horas_totales')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        // campo de curso escolar del modulo
        <label for="curso_escolar" class="block font-semibold"></label>
        <select name="curso_escolar" id="curso_escolar" value="{{ old('curso_escolar', $modulosFormativos->curso_escolar)  }}"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('curso_escolar')])
        >
            <option value="">seleccione</option>
            <option value="PRIMERO" @selected($modulosFormativos->curso_escolar === 'PRIMERO')>Primero</option>
            <option value="SEGUNDO" @selected($modulosFormativos->curso_escolar === 'SEGUNDO')>Segundo</option>
        </select>    
        @error('curso_escolar')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        // campo de centro escolar donde se imparte modulo
        <label for="centro" class="block font-semibold"></label>
        <input type="text" name="centro" id="centro" value="{{ old('centro', $modulosFormativos->centro) }}"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('centro')])>
        @error('centro')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        // campo de la descripcion del modulo
        <label for="descripcion" class="block font-semibold"></label>
        <textarea name="descripcion" id="descripcion" rows="10" cols="30"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('descripcion')])
        >{{ old('descripcion', $modulosFormativos->descripcion) }}</textarea>
        @error('descripcion')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        <input type="submit" value="Modificar módulo formativo">
    </form>
</x-layout>
