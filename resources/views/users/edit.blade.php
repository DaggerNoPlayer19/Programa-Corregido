<x-app-layout>
    @php
        $hideSidebar = Route::is('profile.edit') || Route::is('user.edit') || Route::is('profile.update');
    @endphp

    <div class="flex">
        @unless($hideSidebar)
            <x-sidebar />
        @endunless
        
        <main class="ml-0 lg:ml-64 flex-1 p-3 sm:p-4 md:p-6 bg-gray-100 dark:bg-gray-900 transition-colors duration-300">
            <div class="bg-white dark:bg-gray-800 p-3 sm:p-4 md:p-6 rounded-lg shadow-md dark:shadow-gray-700/30 transition-colors duration-300">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100 transition-colors duration-300">
                            Editar Usuario: {{ $user->name }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400 transition-colors duration-300">
                            Actualiza la información del usuario
                        </p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('users.index') }}" 
                           class="px-4 py-2 bg-gray-500 dark:bg-gray-700 text-white rounded-lg 
                                  hover:bg-gray-600 dark:hover:bg-gray-600 transition-colors duration-300 
                                  text-sm flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>Volver
                        </a>
                        @if($user->id !== auth()->id())
                            <button type="button"
                                    onclick="showDeleteConfirmation()"
                                    class="px-4 py-2 bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-600 
                                           text-white rounded-lg transition-colors duration-300 text-sm flex items-center">
                                <i class="fas fa-trash mr-2"></i>Eliminar
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Formulario -->
                <form id="editUserForm" method="POST" action="{{ route('users.update', $user) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Nombre -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Nombre Completo *
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $user->name) }}" 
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
                               value="{{ old('email', $user->email) }}" 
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
                                <option value="{{ $rol->idrol }}" {{ old('rol_id', $user->rol_id) == $rol->idrol ? 'selected' : '' }}>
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
                            Contraseña (dejar en blanco para no cambiar)
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                                          text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                                          dark:bg-gray-700 dark:text-white transition-colors duration-300 pr-10"
                                   placeholder="Nueva contraseña (opcional)">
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
                            Confirmar Contraseña
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                                          text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                                          dark:bg-gray-700 dark:text-white transition-colors duration-300 pr-10"
                                   placeholder="Confirmar nueva contraseña">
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
                        <button type="button" 
                                onclick="showEditConfirmation()"
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 
                                       text-white rounded-lg transition-colors duration-300 text-sm flex items-center">
                            <i class="fas fa-save mr-2"></i>
                            Actualizar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <!-- Modal de Confirmación para Editar (SIMPLIFICADO) -->
    <div id="editConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-sm w-full mx-auto transform transition-all">
            <!-- Header del Modal -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 text-center">
                <div class="w-16 h-16 rounded-full bg-yellow-100 dark:bg-yellow-900 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-edit text-yellow-600 dark:text-yellow-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">¿Actualizar Usuario?</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    ¿Estás seguro de actualizar la información de <span class="font-semibold">{{ $user->name }}</span>?
                </p>
            </div>

            <!-- Footer del Modal -->
            <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex justify-center space-x-3">
                <button type="button" 
                        onclick="hideEditConfirmation()"
                        class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg 
                               hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300 text-sm w-24">
                    No
                </button>
                <button type="button" 
                        onclick="submitEditForm()"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 
                               text-white rounded-lg transition-colors duration-300 text-sm flex items-center justify-center w-24">
                    <i class="fas fa-check mr-1"></i>
                    Sí
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmación para Eliminar (SIMPLIFICADO) -->
    <div id="deleteConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-sm w-full mx-auto transform transition-all">
            <!-- Header del Modal -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 text-center">
                <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">¿Eliminar Usuario?</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    ¿Estás seguro de eliminar a <span class="font-semibold">{{ $user->name }}</span>?
                </p>
                <p class="text-xs text-red-600 dark:text-red-400 mt-2 font-medium">
                    <i class="fas fa-exclamation-circle mr-1"></i>Esta acción no se puede deshacer
                </p>
            </div>

            <!-- Footer del Modal -->
            <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex justify-center space-x-3">
                <button type="button" 
                        onclick="hideDeleteConfirmation()"
                        class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg 
                               hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300 text-sm w-24">
                    Cancelar
                </button>
                <form id="deleteForm" method="POST" action="{{ route('users.destroy', $user) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-600 
                                   text-white rounded-lg transition-colors duration-300 text-sm flex items-center justify-center w-24">
                        <i class="fas fa-trash mr-1"></i>
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Agregar Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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

        // Función para mostrar modal de confirmación de edición
        function showEditConfirmation() {
            // Obtener valores del formulario
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const roleSelect = document.getElementById('rol_id');
            
            // Validar campos requeridos
            if (!name || !email || !roleSelect.value) {
                alert('Por favor, complete todos los campos requeridos.');
                return;
            }
            
            // Mostrar modal
            const modal = document.getElementById('editConfirmModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        // Función para ocultar modal de edición
        function hideEditConfirmation() {
            const modal = document.getElementById('editConfirmModal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Función para enviar formulario de edición
        function submitEditForm() {
            // Mostrar indicador de carga
            const submitBtn = document.querySelector('#editConfirmModal button[onclick="submitEditForm()"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>';
            submitBtn.disabled = true;
            
            // Enviar formulario
            document.getElementById('editUserForm').submit();
        }

        // Función para mostrar modal de eliminación
        function showDeleteConfirmation() {
            const modal = document.getElementById('deleteConfirmModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        // Función para ocultar modal de eliminación
        function hideDeleteConfirmation() {
            const modal = document.getElementById('deleteConfirmModal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        
        // Detectar y aplicar el tema automáticamente
        document.addEventListener('DOMContentLoaded', function() {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            if (prefersDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                if (e.matches) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            });

            // Cerrar modales con ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    hideEditConfirmation();
                    hideDeleteConfirmation();
                }
            });

            // Cerrar modales al hacer clic fuera
            const modals = ['editConfirmModal', 'deleteConfirmModal'];
            modals.forEach(modalId => {
                document.getElementById(modalId).addEventListener('click', function(e) {
                    if (e.target === this) {
                        if (modalId === 'editConfirmModal') hideEditConfirmation();
                        if (modalId === 'deleteConfirmModal') hideDeleteConfirmation();
                    }
                });
            });
        });
    </script>

    <!-- Estilos para los modales -->
    <style>
        :root {
            color-scheme: light dark;
        }
        
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }
        
        /* Animaciones para modales */
        #editConfirmModal > div,
        #deleteConfirmModal > div {
            animation: modalFadeIn 0.3s ease-out;
        }
        
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        /* Overlay de los modales */
        #editConfirmModal,
        #deleteConfirmModal {
            backdrop-filter: blur(4px);
        }
        
        /* Efecto de carga en botones */
        .fa-spinner {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</x-app-layout>