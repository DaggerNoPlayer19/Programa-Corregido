@csrf

<div class="grid grid-cols-2 gap-4">
    <div>
        <label>Nombre</label>
        <input name="nombre" value="{{ old('nombre', $alumno->nombre ?? '') }}" class="w-full p-2 border rounded">
    </div>

    <div>
        <label>Apellido Paterno</label>
        <input name="apellido_paterno" value="{{ old('apellido_paterno', $alumno->apellido_paterno ?? '') }}" class="w-full p-2 border rounded">
    </div>

    <div>
        <label>Apellido Materno</label>
        <input name="apellido_materno" value="{{ old('apellido_materno', $alumno->apellido_materno ?? '') }}" class="w-full p-2 border rounded">
    </div>

    <div>
        <label>Correo</label>
        <input name="correo" type="email" value="{{ old('correo', $alumno->correo ?? '') }}" class="w-full p-2 border rounded">
    </div>

    <div>
        <label>Matrícula</label>
        <input name="matricula" value="{{ old('matricula', $alumno->matricula ?? '') }}" class="w-full p-2 border rounded">
    </div>

    <div>
        <label>Estado</label>
        <select name="estado" class="w-full p-2 border rounded">
            <option value="activo" {{ (old('estado', $alumno->estado ?? 'activo') == 'activo') ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ (old('estado', $alumno->estado ?? '') == 'inactivo') ? 'selected' : '' }}>Inactivo</option>
        </select>
    </div>

    <div>
        <label>Fecha de nacimiento</label>
        <input name="fecha_nacimiento" type="date" value="{{ old('fecha_nacimiento', isset($alumno->fecha_nacimiento) ? $alumno->fecha_nacimiento->format('Y-m-d') : '') }}" class="w-full p-2 border rounded">
    </div>

    {{-- Descripción --}}
    <div class="col-span-2">
        <label>Descripción</label>
        <textarea name="descripcion" rows="3" class="w-full p-2 border rounded">{{ old('descripcion', $alumno->descripcion ?? '') }}</textarea>
    </div>

    {{-- Select de carreras (muestra nombre) --}}
    <div class="col-span-2">
        <label>Carrera</label>
        <select name="carrera_id" class="w-full p-2 border rounded">
            <option value="">-- Selecciona una carrera --</option>
            @foreach($carreras as $carrera)
                <option value="{{ $carrera->idcarrera }}" {{ (old('carrera_id', $alumno->carrera_id ?? '') == $carrera->idcarrera) ? 'selected' : '' }}>
                    {{ $carrera->descripcion }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="mt-4">
    <button class="px-4 py-2 bg-green-600 text-white rounded" type="submit">Guardar</button>
</div>
