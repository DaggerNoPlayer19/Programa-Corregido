@csrf

<div class="space-y-6">
    <!-- Nombre -->
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Nombre Completo *
        </label>
        <input type="text" 
               id="name" 
               name="name" 
               value="{{ old('name', $user->name ?? '') }}" 
               required
               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                      text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                      dark:bg-gray-700 dark:text-white transition-colors duration-300">
        @error('name')
            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <!-- Email -->
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Correo Electrónico *
        </label>
        <input type="email" 
               id="email" 
               name="email" 
               value="{{ old('email', $user->email ?? '') }}" 
               required
               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                      text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                      dark:bg-gray-700 dark:text-white transition-colors duration-300">
        @error('email')
            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <!-- Rol -->
    <div>
        <label for="rol_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Rol *
        </label>
        <select id="rol_id" 
                name="rol_id" 
                required
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                       text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                       dark:bg-gray-700 dark:text-white transition-colors duration-300">
            <option value="">Selecciona un rol</option>
            @foreach($roles as $rol)
                <option value="{{ $rol->idrol }}" 
                    {{ old('rol_id', $user->rol_id ?? '') == $rol->idrol ? 'selected' : '' }}>
                    {{ $rol->descripcion }}
                </option>
            @endforeach
        </select>
        @error('rol_id')
            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <!-- Contraseña -->
    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Contraseña {{ isset($user) ? '(dejar en blanco para no cambiar)' : '*' }}
        </label>
        <div class="relative">
            <input type="password" 
                   id="password" 
                   name="password" 
                   {{ !isset($user) ? 'required' : '' }}
                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                          text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                          dark:bg-gray-700 dark:text-white transition-colors duration-300 pr-10">
            <button type="button" 
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300"
                    onclick="togglePassword('password', this)">
                <i class="fas fa-eye"></i>
            </button>
        </div>
        @error('password')
            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <!-- Confirmar Contraseña -->
    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Confirmar Contraseña {{ isset($user) ? '(dejar en blanco para no cambiar)' : '*' }}
        </label>
        <div class="relative">
            <input type="password" 
                   id="password_confirmation" 
                   name="password_confirmation" 
                   {{ !isset($user) ? 'required' : '' }}
                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                          text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                          dark:bg-gray-700 dark:text-white transition-colors duration-300 pr-10">
            <button type="button" 
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300"
                    onclick="togglePassword('password_confirmation', this)">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>

    <!-- Botones -->
    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
        <a href="{{ route('users.index') }}" 
           class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg 
                  hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300 text-sm">
            Cancelar
        </a>
        <button type="submit" 
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 
                       text-white rounded-lg transition-colors duration-300 text-sm flex items-center">
            <i class="fas fa-save mr-2"></i>
            {{ isset($user) ? 'Actualizar Usuario' : 'Crear Usuario' }}
        </button>
    </div>
</div>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>