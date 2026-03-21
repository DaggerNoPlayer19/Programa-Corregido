@if(session('success'))
    <div class="mb-4 p-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-600 dark:text-green-400 mr-3"></i>
            <span class="text-green-800 dark:text-green-300 font-medium">{{ session('success') }}</span>
        </div>
    </div>
@endif

@if($errors->any())
    <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg">
        <div class="flex items-center mb-2">
            <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 mr-2"></i>
            <span class="text-red-800 dark:text-red-300 font-medium">Por favor corrige los siguientes errores:</span>
        </div>
        <ul class="list-disc pl-5 text-red-700 dark:text-red-400">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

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
                <!-- Header Responsive -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-gray-100 transition-colors duration-300">Editar Alumno</h2>
                    <div class="flex space-x-2">
                        <a href="{{ route('alumnos.index') }}" 
                           class="px-4 py-2 bg-gray-500 dark:bg-gray-700 text-white rounded-lg 
                                  hover:bg-gray-600 dark:hover:bg-gray-600 transition-colors duration-300 
                                  text-sm flex items-center w-full sm:w-auto justify-center">
                            <i class="fas fa-arrow-left mr-2"></i>Volver
                        </a>
                        <button type="button"
                                onclick="showDeleteConfirmation()"
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-600 
                                       text-white rounded-lg transition-colors duration-300 text-sm flex items-center">
                            <i class="fas fa-trash mr-2"></i>Eliminar
                        </button>
                    </div>
                </div>

                {{-- form: POST + method spoofing PUT hacia alumnos.update --}}
                <form id="editAlumnoForm" method="POST" action="{{ route('alumnos.update', $alumno) }}">
                    @method('PUT')
                    @include('alumnos._form2')
                </form>
            </div>
        </main>
    </div>

    <!-- Modal de Confirmación para Editar Alumno (SIMPLIFICADO) -->
    <div id="editConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-sm w-full mx-auto transform transition-all">
            <!-- Header del Modal -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 text-center">
                <div class="w-16 h-16 rounded-full bg-yellow-100 dark:bg-yellow-900 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-edit text-yellow-600 dark:text-yellow-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">¿Actualizar Alumno?</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    ¿Estás seguro de actualizar la información del alumno <span class="font-semibold">{{ $alumno->nombre ?? 'este alumno' }}</span>?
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

    <!-- Modal de Confirmación para Eliminar Alumno (SIMPLIFICADO) -->
    <div id="deleteConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-sm w-full mx-auto transform transition-all">
            <!-- Header del Modal -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 text-center">
                <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">¿Eliminar Alumno?</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                    ¿Estás seguro de eliminar a <span class="font-semibold">{{ $alumno->nombre ?? 'este alumno' }}</span>?
                </p>
                <p class="text-xs text-red-600 dark:text-red-400 font-medium">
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
                <form id="deleteForm" method="POST" action="{{ route('alumnos.destroy', $alumno) }}">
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
        // Función para validar campos antes de mostrar modal
        function validateForm() {
            const requiredFields = document.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;
            const missingFields = [];
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    const label = document.querySelector(`label[for="${field.id}"]`) || 
                                 field.previousElementSibling?.querySelector('label') ||
                                 field.parentElement?.previousElementSibling;
                    
                    let fieldName = 'Campo';
                    if (label && label.textContent) {
                        fieldName = label.textContent.replace('*', '').trim();
                    } else if (field.placeholder) {
                        fieldName = field.placeholder;
                    } else if (field.name) {
                        fieldName = field.name.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
                    }
                    
                    missingFields.push(fieldName);
                }
            });
            
            if (!isValid) {
                const fieldsList = missingFields.map(field => `• ${field}`).join('\n');
                alert(`Por favor, completa los siguientes campos requeridos:\n\n${fieldsList}`);
                
                // Enfocar el primer campo vacío
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.focus();
                        return;
                    }
                });
            }
            
            return isValid;
        }

        // Función para mostrar modal de confirmación de edición
        function showEditConfirmation() {
            if (!validateForm()) {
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
            document.getElementById('editAlumnoForm').submit();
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
        
        // Detectar y aplicar el tema automáticamente según las preferencias del sistema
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

            // Cambiar botón Guardar por botón con modal
            const submitButton = document.querySelector('form button[type="submit"]');
            if (submitButton && submitButton.textContent.includes('Guardar')) {
                submitButton.type = 'button';
                submitButton.onclick = showEditConfirmation;
                submitButton.innerHTML = '<i class="fas fa-save mr-2"></i>Guardar';
            }
        });
    </script>

    <!-- Estilos para los modales -->
    <style>
        :root {
            color-scheme: light dark;
        }
        
        /* Transiciones suaves para cambios de tema */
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
        
        /* Estilos para selectores en modo oscuro */
        select option {
            background-color: white;
            color: black;
        }
        
        /* En modo oscuro, las opciones del select tienen colores contrastantes */
        .dark select option {
            background-color: #374151; /* gray-700 */
            color: #f9fafb; /* gray-50 */
        }
        
        /* Estilos para inputs readonly en modo oscuro */
        .dark input[readonly],
        .dark select[disabled],
        .dark textarea[readonly] {
            background-color: #4b5563 !important; /* gray-600 */
            color: #d1d5db !important; /* gray-300 */
            border-color: #6b7280 !important; /* gray-500 */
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