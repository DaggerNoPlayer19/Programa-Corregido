<x-app-layout>
    @php
        $hideSidebar = Route::is('profile.edit') || Route::is('user.edit') || Route::is('profile.update');
    @endphp

    <div class="flex">  
            <x-sidebar />       
        <main class="ml-0 lg:ml-64 flex-1 p-3 sm:p-4 md:p-6 bg-gray-100 dark:bg-gray-900 min-h-screen transition-colors duration-300">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 transition-colors duration-300">
                <!-- Header Responsive -->
                <div class="px-4 sm:px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <div class="mb-3 sm:mb-0">
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-gray-100 transition-colors duration-300">
                                Mi Perfil
                            </h2>
                            <p class="text-gray-600 dark:text-gray-400 mt-1 text-sm sm:text-base transition-colors duration-300">
                                Actualiza la información de tu cuenta
                            </p>
                        </div>
                        
                    </div>
                </div>

                <!-- Contenido -->
                <div class="p-4 sm:p-6">
                    <!-- Sección 1: Información del Perfil -->
                    <div class="mb-8 pb-8 border-b border-gray-200 dark:border-gray-700">
                        <header class="mb-6">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Información del Perfil') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                {{ __("Actualiza la información de perfil y dirección de email de tu cuenta.") }}
                            </p>
                        </header>

                        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                            @csrf
                        </form> 

                        <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                            @csrf
                            @method('patch')

                            <div>
                                <x-input-label for="name" :value="__('Nombre')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" readonly />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                                <p class="text-sm text-gray-500 mt-1">El nombre no se puede modificar.</p>
                            </div>

                            <div>
                                <x-input-label for="email" :value="__('Correo Electrónico')" />
                                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                    <div class="mt-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
                                        <p class="text-sm text-yellow-800 dark:text-yellow-300">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>
                                            {{ __('Tu dirección de correo electrónico no está verificada.') }}
                                        </p>
                                        <button form="send-verification" class="mt-2 text-sm text-yellow-700 dark:text-yellow-400 hover:text-yellow-900 dark:hover:text-yellow-300 underline focus:outline-none focus:ring-2 focus:ring-yellow-500 rounded">
                                            {{ __('Haz clic aquí para reenviar el correo de verificación.') }}
                                        </button>

                                        @if (session('status') === 'verification-link-sent')
                                            <p class="mt-2 text-sm text-green-600 dark:text-green-400">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                {{ __('Se ha enviado un nuevo enlace de verificación a tu dirección de correo electrónico.') }}
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button class="px-6 py-2">
                                    <i class="fas fa-save mr-2"></i>{{ __('Guardar') }}
                                </x-primary-button>

                                @if (session('status') === 'profile-updated')
                                    <p
                                        x-data="{ show: true }"
                                        x-show="show"
                                        x-transition
                                        x-init="setTimeout(() => show = false, 3000)"
                                        class="text-sm text-green-600 dark:text-green-400 flex items-center"
                                    >
                                        <i class="fas fa-check-circle mr-2"></i>{{ __('Guardado.') }}
                                    </p>
                                @endif
                            </div>
                        </form>
                    </div>

                    <!-- Sección 2: Actualizar Contraseña -->
                    <div class="mb-8">
                        <header class="mb-6">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Actualizar Contraseña') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                {{ __('Asegúrate de que tu cuenta use una contraseña larga y aleatoria para mantenerla segura.') }}
                            </p>
                        </header>

                        <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                            @csrf
                            @method('put')

                            <div>
                                <x-input-label for="current_password" :value="__('Contraseña Actual')" />
                                <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
                                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password" :value="__('Nueva Contraseña')" />
                                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password_confirmation" :value="__('Confirmar Contraseña')" />
                                <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                            </div>

                            <!-- Indicadores de seguridad -->
                            <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    <i class="fas fa-shield-alt mr-1"></i>Requisitos de seguridad:
                                </h4>
                                <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                    <li class="flex items-center">
                                        <i class="fas fa-check text-green-500 mr-2 text-xs"></i>
                                        Mínimo 8 caracteres
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check text-green-500 mr-2 text-xs"></i>
                                        Letras mayúsculas y minúsculas
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check text-green-500 mr-2 text-xs"></i>
                                        Al menos un número
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check text-green-500 mr-2 text-xs"></i>
                                        Caracteres especiales recomendados
                                    </li>
                                </ul>
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button class="px-6 py-2 bg-red-600 hover:bg-red-700">
                                    <i class="fas fa-key mr-2"></i>{{ __('Actualizar Contraseña') }}
                                </x-primary-button>

                                @if (session('status') === 'password-updated')
                                    <p
                                        x-data="{ show: true }"
                                        x-show="show"
                                        x-transition
                                        x-init="setTimeout(() => show = false, 3000)"
                                        class="text-sm text-green-600 dark:text-green-400 flex items-center"
                                    >
                                        <i class="fas fa-check-circle mr-2"></i>{{ __('Contraseña actualizada.') }}
                                    </p>
                                @endif
                            </div>
                        </form>
                    </div>

                    <!-- Sección 3: Información de la cuenta -->
                    <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
                        <header class="mb-6">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Información de la Cuenta') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                {{ __('Detalles y estadísticas de tu cuenta.') }}
                            </p>
                        </header>

                        <div class="bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <!-- Rol del usuario -->
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                                        <i class="fas fa-user-tag mr-2"></i>Rol en el sistema
                                    </p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                        @php
                                            $roles = [
                                                1 => 'Psicóloga',
                                                2 => 'Psicopedagoga',
                                                3 => 'Administrador',
                                                4 => 'Alumno',
                                                5 => 'Profesor'
                                            ];
                                            $rol = $roles[auth()->user()->rol_id] ?? 'Usuario';
                                        @endphp
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                            {{ auth()->user()->rol_id == 3 ? 'bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300' : 
                                               (in_array(auth()->user()->rol_id, [1, 2]) ? 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300' :
                                               'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300') }}">
                                            {{ $rol }}
                                        </span>
                                    </p>
                                </div>
                                <!-- Fecha de registro -->
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                                        <i class="fas fa-calendar-plus mr-2"></i>Fecha de registro
                                    </p>
                                    <p class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                        {{ auth()->user()->created_at->format('d/m/Y') }}
                                    </p>
                                </div>

                                <!-- Última actualización -->
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                                        <i class="fas fa-clock mr-2"></i>Última actualización
                                    </p>
                                    <p class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                        {{ auth()->user()->updated_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>

                                <!-- Acciones rápidas -->
                                <div class="md:col-span-2 lg:col-span-1">
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">
                                        <i class="fas fa-bolt mr-2"></i>Acciones rápidas
                                    </p>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('dashboard') }}" 
                                        class="inline-flex items-center px-3 py-2 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-md hover:bg-blue-200 dark:hover:bg-blue-800/40 transition-colors duration-300 text-sm">
                                            <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Agregar Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        // Detectar y aplicar el tema automáticamente según las preferencias del sistema
        document.addEventListener('DOMContentLoaded', function() {
            // Verificar preferencia del sistema
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            // Aplicar tema automáticamente
            if (prefersDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            
            // Escuchar cambios en la preferencia del sistema
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                if (e.matches) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            });

            // Mejorar experiencia en formularios
            const passwordInputs = document.querySelectorAll('input[type="password"]');
            passwordInputs.forEach(input => {
                // Agregar toggle de visibilidad
                const parent = input.parentElement;
                if (parent) {
                    const toggleBtn = document.createElement('button');
                    toggleBtn.type = 'button';
                    toggleBtn.className = 'absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300';
                    toggleBtn.innerHTML = '<i class="fas fa-eye"></i>';
                    toggleBtn.style.top = 'calc(50% + 0.5rem)'; // Ajustar posición
                    
                    parent.style.position = 'relative';
                    input.style.paddingRight = '2.5rem';
                    
                    toggleBtn.addEventListener('click', function() {
                        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                        input.setAttribute('type', type);
                        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
                    });
                    
                    parent.appendChild(toggleBtn);
                }
            });
        });
    </script>

    <style>
        :root {
            color-scheme: light dark;
        }
        
        /* Transiciones suaves para cambios de tema */
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }
        
        /* Mejoras para inputs de contraseña */
        .password-container {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #6b7280;
        }
        
        .password-toggle:hover {
            color: #4b5563;
        }
        
        .dark .password-toggle {
            color: #9ca3af;
        }
        
        .dark .password-toggle:hover {
            color: #d1d5db;
        }
        
        /* Animaciones para mensajes de éxito */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.3s ease-out;
        }
        
        /* Estilos para badges de estado */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .quick-actions a {
                width: 100%;
                justify-content: center;
            }
        }
        
        /* Soporte para preferencia de movimiento reducido */
        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>
</x-app-layout>