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
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-gray-100 transition-colors duration-300">Crear Alumno</h2>
                    <a href="{{ route('alumnos.index') }}" 
                       class="px-4 py-2 bg-gray-500 dark:bg-gray-700 text-white rounded-lg hover:bg-gray-600 dark:hover:bg-gray-600 transition-colors duration-300 text-sm flex items-center w-full sm:w-auto justify-center">
                        <i class="fas fa-arrow-left mr-2"></i>Volver
                    </a>
                </div>

                {{-- form: POST hacia alumnos.store --}}
                <form id="createAlumnoForm" method="POST" action="{{ route('alumnos.store') }}">
                    @include('alumnos._form') {{-- aquí ya está @csrf y el botón Guardar --}}
                </form>
            </div>
        </main>
    </div>

    <!-- Modal de Confirmación para Crear Alumno (SIMPLIFICADO) -->
    <div id="createConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-sm w-full mx-auto transform transition-all">
            <!-- Header del Modal -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 text-center">
                <div class="w-16 h-16 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-plus text-green-600 dark:text-green-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">¿Crear Alumno?</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    ¿Estás seguro de crear un nuevo alumno con los datos proporcionados?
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
                        class="px-4 py-2 bg-green-600 hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-600 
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

        // Función para mostrar modal de confirmación
        function showCreateConfirmation() {
            if (!validateForm()) {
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
            document.getElementById('createAlumnoForm').submit();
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

            // Cambiar botón Guardar por botón con modal
            const submitButton = document.querySelector('form button[type="submit"]');
            if (submitButton) {
                submitButton.type = 'button';
                submitButton.onclick = showCreateConfirmation;
                submitButton.innerHTML = '<i class="fas fa-save mr-2"></i>Guardar';
            }
        });
    </script>

    <!-- Estilos para el modal -->
    <style>
        :root {
            color-scheme: light dark;
        }
        
        /* Transiciones suaves para cambios de tema */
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