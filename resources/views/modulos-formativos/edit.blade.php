<x-layout>
    <h1>Modificar módulo formativo {{ $moduloFormativo->id }}</h1>
    <p>{{ $moduloFormativo['nombre'] }}</p>

    <form action="{{ route('modulos-formativos.update', $moduloFormativo->id) }}" method="POST">
        @csrf
        @method('PUT')
        // campo de codigo de ciclo
        <label for="codigo_ciclo" class="block font-semibold"></label>
        <input type="text" name="codigo_ciclo" id="nomcodigo_ciclobre" value="{{ old('ciclo_formativo_id', $moduloFormativo['ciclo_formativo_id']) }}"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('ciclo_formativo_id')])>
        @error('codigo_ciclo')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        // campo de nombre
        <label for="nombre" class="block font-semibold">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $moduloFormativo['nombre']) }}"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('nombre')])>
        @error('nombre')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        // campo de codigo del modulo
        <label for="codigo" class="block font-semibold"></label>
        <input type="text" name="codigo" id="codigo" value="{{ old('codigo', $moduloFormativo['codigo']) }}"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('codigo')])>
        @error('codigo')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        // campo de horas totales que tiene modulo
        <label for="horas_totales" class="block font-semibold"></label>
        <input type="number" name="horas_totales" id="horas_totales" value="{{ old('horas_totales', $moduloFormativo['horas_totales']) }}"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('horas_totales')])>
        @error('horas_totales')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        // campo de curso escolar del modulo
        <label for="curso_escolar" class="block font-semibold"></label>
        <select name="curso_escolar" id="curso_escolar" value="{{ old('curso_escolar', $moduloFormativo['curso_escolar'])  }}"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('curso_escolar')])
        >
            <option value="">seleccione</option>
            <option value="PRIMERO" @selected($moduloFormativo['curso_escolar'] === 'PRIMERO')>Primero</option>
            <option value="SEGUNDO" @selected($moduloFormativo['curso_escolar'] === 'SEGUNDO')>Segundo</option>
        </select>    
        @error('curso_escolar')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        // campo de centro escolar donde se imparte modulo
        <label for="centro" class="block font-semibold"></label>
        <input type="text" name="centro" id="centro" value="{{ old('centro', $moduloFormativo['centro']) }}"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('centro')])>
        @error('centro')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        // campo de la descripcion del modulo
        <label for="descripcion" class="block font-semibold"></label>
        <textarea name="descripcion" id="descripcion" rows="10" cols="30"
            @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('descripcion')])
        >{{ old('descripcion', $moduloFormativo['descripcion']) }}</textarea>
        @error('descripcion')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        <input type="submit" value="Modificar módulo formativo">
    </form>
</x-layout>
