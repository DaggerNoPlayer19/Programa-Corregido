<!-- FORMULARIO PRINCIPAL -->
<form method="POST" action="{{ route('alumnos.update', $alumno) }}">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
        <!-- Nombre -->
        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Nombre</label>
            <input name="nombre" value="{{ old('nombre', $alumno->nombre ?? '') }}"
                   class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-sm transition-colors duration-300" 
                   readonly>
        </div>

        <!-- Apellido Paterno -->
        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Apellido Paterno</label>
            <input name="apellido_paterno" value="{{ old('apellido_paterno', $alumno->apellido_paterno ?? '') }}"
                   class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-sm transition-colors duration-300" 
                   readonly>
        </div>

        <!-- Apellido Materno -->
        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Apellido Materno</label>
            <input name="apellido_materno" value="{{ old('apellido_materno', $alumno->apellido_materno ?? '') }}"
                   class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-sm transition-colors duration-300" 
                   readonly>
        </div>

        <!-- Correo -->
        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Correo</label>
            <input name="correo" type="email" value="{{ old('correo', $alumno->correo ?? '') }}"
                   class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-sm transition-colors duration-300" 
                   readonly>
        </div>

        <!-- Matrícula -->
        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Matrícula</label>
            <input name="matricula" value="{{ old('matricula', $alumno->matricula ?? '') }}"
                   class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-sm transition-colors duration-300" 
                   readonly>
        </div>

        <!-- Estado -->
        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Estado</label>
            <select name="estado" 
                    class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                <option value="activo" {{ (old('estado', $alumno->estado ?? 'activo') == 'activo') ? 'selected' : '' }}>Activo</option>
                <option value="inactivo" {{ (old('estado', $alumno->estado ?? '') == 'inactivo') ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <!-- Fecha de nacimiento -->
        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Fecha de nacimiento</label>
            <input name="fecha_nacimiento" type="date"
                   value="{{ old('fecha_nacimiento', isset($alumno->fecha_nacimiento) ? $alumno->fecha_nacimiento->format('Y-m-d') : '') }}"
                   class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-sm transition-colors duration-300" 
                   readonly>
        </div>

        <!-- Espacio vacío para alinear en desktop -->
        <div class="hidden md:block"></div>

        <!-- Descripción -->
        <div class="col-span-1 md:col-span-2 space-y-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Descripción</label>
            <textarea name="descripcion" rows="4"
                      class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300 text-sm resize-vertical bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">{{ old('descripcion', $alumno->descripcion ?? '') }}</textarea>
        </div>

        <!-- Carrera -->
        <div class="col-span-1 md:col-span-2 space-y-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Carrera</label>
            <select class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-sm transition-colors duration-300" disabled>
                <option value="">-- Selecciona una carrera --</option>
                @foreach($carreras as $carrera)
                    <option value="{{ $carrera->idcarrera }}"
                        {{ (old('carrera_id', $alumno->carrera_id ?? '') == $carrera->idcarrera) ? 'selected' : '' }}>
                        {{ $carrera->descripcion }}
                    </option>
                @endforeach
            </select>
            <input type="hidden" name="carrera_id" value="{{ old('carrera_id', $alumno->carrera_id ?? '') }}">
        </div>
    </div>

    <!-- Botón de guardar -->
    <div class="mt-6 flex justify-end">
 
<button type="button" onclick="showEditConfirmation()" class="px-6 py-3 bg-green-600 dark:bg-green-700 text-white rounded-lg hover:bg-green-700 dark:hover:bg-green-600 transition-colors duration-300 text-sm font-medium flex items-center">
    <i class="fas fa-save mr-2"></i>Guardar
</button>

        
    </div>
</form>

{{-- 🔹 SECCIÓN SEPARADA PARA OBSERVACIONES --}}
<div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-6 transition-colors duration-300">
    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4 transition-colors duration-300">Observaciones</h3>

    <!-- Botón para agregar observación -->
    <div class="flex justify-start mb-4">
        <button type="button"
                onclick="document.getElementById('formObservacion').classList.toggle('hidden')"
                class="px-4 py-2 bg-blue-600 dark:bg-blue-700 text-white rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors duration-300 text-sm font-medium flex items-center">
            <i class="fas fa-plus mr-2"></i>Agregar Observación
        </button>
    </div>

    {{-- FORMULARIO SEPARADO PARA OBSERVACIONES --}}
    <form id="formObservacion" class="hidden bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg border border-gray-200 dark:border-gray-700 mb-6 transition-colors duration-300"
          action="{{ route('observaciones.store', $alumno) }}" method="POST">
        @csrf
        <div class="space-y-3">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Nueva Observación</label>
            <textarea name="contenido" rows="3" placeholder="Escribe una observación..."
                      class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300 text-sm resize-vertical bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500"></textarea>
            
            <div class="flex justify-end space-x-3">
                <button type="button"
                        onclick="document.getElementById('formObservacion').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-500 dark:bg-gray-700 text-white rounded-lg hover:bg-gray-600 dark:hover:bg-gray-600 transition-colors duration-300 text-sm">
                    Cancelar
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-green-600 dark:bg-green-700 text-white rounded-lg hover:bg-green-700 dark:hover:bg-green-600 transition-colors duration-300 text-sm font-medium flex items-center">
                    <i class="fas fa-save mr-2"></i>Guardar observación
                </button>


            </div>
        </div>
    </form>

    {{-- Listado de observaciones --}}
    <div class="space-y-3">
        @forelse ($alumno->observaciones as $obs)
            <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 transition-colors duration-300">
                <div class="flex-1">
                    <p class="text-gray-800 dark:text-gray-200 text-sm transition-colors duration-300">{{ $obs->contenido }}</p>
                    <small class="text-gray-500 dark:text-gray-400 text-xs transition-colors duration-300">{{ $obs->created_at->format('d/m/Y H:i') }}</small>
                </div>
                <form action="{{ route('observaciones.destroy', $obs) }}" method="POST" 
                      onsubmit="return confirm('¿Eliminar observación?')" class="flex-shrink-0">
                    @csrf
                    @method('DELETE')
                    <button class="px-3 py-1 bg-red-600 dark:bg-red-700 text-white rounded text-sm hover:bg-red-700 dark:hover:bg-red-600 transition-colors duration-300 flex items-center">
                        <i class="fas fa-trash mr-1"></i>Eliminar
                    </button>
                </form>
            </div>
        @empty
            <div class="text-center py-6 text-gray-500 dark:text-gray-400 transition-colors duration-300">
                <i class="fas fa-clipboard-list text-2xl mb-2 text-gray-300 dark:text-gray-600"></i>
                <p class="text-sm">No hay observaciones registradas</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Agregar Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">