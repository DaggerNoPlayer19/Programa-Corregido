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
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100 transition-colors duration-300">Crear Nuevo Usuario</h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400 transition-colors duration-300">
                            Completa el formulario para registrar un nuevo usuario
                        </p>
                    </div>
                    <a href="{{ route('users.index') }}" 
                       class="px-4 py-2 bg-gray-500 dark:bg-gray-700 text-white rounded-lg 
                              hover:bg-gray-600 dark:hover:bg-gray-600 transition-colors duration-300 
                              text-sm flex items-center w-full sm:w-auto justify-center">
                        <i class="fas fa-arrow-left mr-2"></i>Volver
                    </a>
                </div>

                <!-- Formulario -->
                <form id="createUserForm" method="POST" action="{{ route('users.store') }}" class="space-y-6">
                    @csrf
                    
                    <!-- Nombre -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Nombre Completo *
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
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
                               value="{{ old('email') }}" 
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
                                <option value="{{ $rol->idrol }}" {{ old('rol_id') == $rol->idrol ? 'selected' : '' }}>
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
                            Contraseña *
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   required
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
                            Confirmar Contraseña *
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   required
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
                        <button type="button" 
                                onclick="showCreateConfirmation()"
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 
                                       text-white rounded-lg transition-colors duration-300 text-sm flex items-center">
                            <i class="fas fa-save mr-2"></i>
                            Crear Usuario
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <!-- Modal de Confirmación para Crear (SIMPLIFICADO) -->
    <div id="createConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-sm w-full mx-auto transform transition-all">
            <!-- Header del Modal -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 text-center">
                <div class="w-16 h-16 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-plus text-blue-600 dark:text-blue-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">¿Crear Usuario?</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    ¿Estás seguro de crear un nuevo usuario con los datos proporcionados?
                </p>
            </div>

            <!-- Footer del Modal -->
            <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex justify-center space-x-3">
                <button type="button" 
                        onclick="hideCreateConfirmation()"
                        class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg 
                               hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300 text-sm w-24">
                    No
                </button>
                <button type="button" 
                        onclick="submitCreateForm()"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 
                               text-white rounded-lg transition-colors duration-300 text-sm flex items-center justify-center w-24">
                    <i class="fas fa-check mr-1"></i>
                    Sí
                </button>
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

        // Función para mostrar modal de confirmación
        function showCreateConfirmation() {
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
            const modal = document.getElementById('createConfirmModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        // Función para ocultar modal
        function hideCreateConfirmation() {
            const modal = document.getElementById('createConfirmModal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Función para enviar formulario
        function submitCreateForm() {
            // Mostrar indicador de carga
            const submitBtn = document.querySelector('#createConfirmModal button[onclick="submitCreateForm()"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>';
            submitBtn.disabled = true;
            
            // Enviar formulario
            document.getElementById('createUserForm').submit();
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

            // Cerrar modal con ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    hideCreateConfirmation();
                }
            });

            // Cerrar modal al hacer clic fuera
            document.getElementById('createConfirmModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    hideCreateConfirmation();
                }
            });
        });
    </script>

    <!-- Estilos para el modal -->
    <style>
        :root {
            color-scheme: light dark;
        }
        
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }
        
        /* Animación para modal */
        #createConfirmModal > div {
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
        
        /* Overlay del modal */
        #createConfirmModal {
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