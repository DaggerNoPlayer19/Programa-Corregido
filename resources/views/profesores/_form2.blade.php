@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
    <!-- Nombre -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Nombre</label>
        <input name="nombre" value="{{ old('nombre', $profesor->nombre ?? '') }}"
               class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                      bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 
                      text-sm transition-colors duration-300" 
               readonly>
    </div>

    <!-- Apellido Paterno -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Apellido Paterno</label>
        <input name="apellido_paterno" value="{{ old('apellido_paterno', $profesor->apellido_paterno ?? '') }}"
               class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                      bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 
                      text-sm transition-colors duration-300" 
               readonly>
    </div>

    <!-- Apellido Materno -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Apellido Materno</label>
        <input name="apellido_materno" value="{{ old('apellido_materno', $profesor->apellido_materno ?? '') }}"
               class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                      bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 
                      text-sm transition-colors duration-300" 
               readonly>
    </div>

    <!-- Correo -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Correo</label>
        <input name="correo" type="email" value="{{ old('correo', $profesor->correo ?? '') }}"
               class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                      bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 
                      text-sm transition-colors duration-300" 
               readonly>
    </div>

    <!-- Número de empleado -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Número de empleado</label>
        <input name="numero_empleado" value="{{ old('numero_empleado', $profesor->numero_empleado ?? '') }}"
               class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                      bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 
                      text-sm transition-colors duration-300" 
               readonly>
    </div>

    <!-- Estado -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Estado</label>
        <select name="estado" 
                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                       transition-colors duration-300 text-sm 
                       bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
            <option value="activo" {{ (old('estado', $profesor->estado ?? 'activo') == 'activo') ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ (old('estado', $profesor->estado ?? '') == 'inactivo') ? 'selected' : '' }}>Inactivo</option>
        </select>
        @error('estado')
            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
        @enderror
    </div>

    <!-- Fecha de nacimiento -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Fecha de nacimiento</label>
        <input name="fecha_nacimiento" type="date"
               value="{{ old('fecha_nacimiento', isset($profesor->fecha_nacimiento) ? $profesor->fecha_nacimiento->format('Y-m-d') : '') }}"
               class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                      bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 
                      text-sm transition-colors duration-300" 
               readonly>
    </div>

    <!-- Espacio vacío para alinear en desktop -->
    <div class="hidden md:block"></div>

    <!-- Descripción -->
    <div class="col-span-1 md:col-span-2 space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Descripción</label>
        <textarea name="descripcion" rows="4" 
                  class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                         focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                         transition-colors duration-300 text-sm resize-vertical
                         bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                         placeholder-gray-400 dark:placeholder-gray-500">{{ old('descripcion', $profesor->descripcion ?? '') }}</textarea>
        @error('descripcion')
            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
        @enderror
    </div>
</div>

<!-- Botón de guardar -->
<div class="mt-6 flex justify-end">
<button type="button" onclick="showEditConfirmation()" class="px-6 py-3 bg-green-600 dark:bg-green-700 text-white rounded-lg hover:bg-green-700 dark:hover:bg-green-600 transition-colors duration-300 text-sm font-medium flex items-center">
    <i class="fas fa-save mr-2"></i>Guardar
</button>
</div>