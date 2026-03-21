@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
    <!-- Nombre -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">Nombre</label>
        <input name="nombre" value="{{ old('nombre', $profesor->nombre ?? '') }}" 
               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
        @error('nombre')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Apellido Paterno -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">Apellido Paterno</label>
        <input name="apellido_paterno" value="{{ old('apellido_paterno', $profesor->apellido_paterno ?? '') }}" 
               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
        @error('apellido_paterno')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Apellido Materno -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">Apellido Materno</label>
        <input name="apellido_materno" value="{{ old('apellido_materno', $profesor->apellido_materno ?? '') }}" 
               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
        @error('apellido_materno')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Correo -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">Correo</label>
        <input name="correo" type="email" value="{{ old('correo', $profesor->correo ?? '') }}" 
               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
        @error('correo')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Número de empleado -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">Número de empleado</label>
        <input name="numero_empleado" value="{{ old('numero_empleado', $profesor->numero_empleado ?? '') }}" 
               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
        @error('numero_empleado')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Estado -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">Estado</label>
        <select name="estado" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm bg-white">
            <option value="activo" {{ (old('estado', $profesor->estado ?? 'activo') == 'activo') ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ (old('estado', $profesor->estado ?? '') == 'inactivo') ? 'selected' : '' }}>Inactivo</option>
        </select>
        @error('estado')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Fecha de nacimiento -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">Fecha de nacimiento</label>
        <input name="fecha_nacimiento" type="date" value="{{ old('fecha_nacimiento', isset($profesor->fecha_nacimiento) ? $profesor->fecha_nacimiento->format('Y-m-d') : '') }}" 
               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
        @error('fecha_nacimiento')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Espacio vacío para alinear en desktop -->
    <div class="hidden md:block"></div>

    <!-- Descripción -->
    <div class="col-span-1 md:col-span-2 space-y-2">
        <label class="block text-sm font-medium text-gray-700">Descripción</label>
        <textarea name="descripcion" rows="4" 
                  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm resize-vertical">{{ old('descripcion', $profesor->descripcion ?? '') }}</textarea>
        @error('descripcion')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<!-- Botón de guardar -->
<div class="mt-6 flex justify-end">
    <button class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm font-medium flex items-center" type="submit">
        <i class="fas fa-save mr-2"></i>Guardar
    </button>
</div>