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
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-gray-100 transition-colors duration-300">Mis Tests Asignados</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600 dark:text-gray-400 transition-colors duration-300">Bienvenido, {{ $profesor->nombre ?? Auth::user()->name }}</span>
                    </div>
                </div>

                <!-- Información del Profesor -->
                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4 mb-6 transition-colors duration-300">
                    <h3 class="text-lg font-semibold text-green-800 dark:text-green-300 mb-3 transition-colors duration-300">Información del Profesor</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div class="flex items-center">
                            <i class="fas fa-user mr-2 text-green-600 dark:text-green-400 transition-colors duration-300"></i>
                            <span class="text-green-800 dark:text-green-300 transition-colors duration-300">
                                <strong class="text-green-900 dark:text-green-200">Nombre:</strong> 
                                {{ $profesor->nombre }} {{ $profesor->apellido_paterno }} {{ $profesor->apellido_materno }}
                            </span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-id-card mr-2 text-green-600 dark:text-green-400 transition-colors duration-300"></i>
                            <span class="text-green-800 dark:text-green-300 transition-colors duration-300">
                                <strong class="text-green-900 dark:text-green-200">Núm. Empleado:</strong> {{ $profesor->numero_empleado }}
                            </span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clipboard-list mr-2 text-green-600 dark:text-green-400 transition-colors duration-300"></i>
                            <span class="text-green-800 dark:text-green-300 transition-colors duration-300">
                                <strong class="text-green-900 dark:text-green-200">Tests Asignados:</strong> {{ $testsAsignados->count() }}
                            </span>
                        </div>
                    </div>
                </div>

               <!-- Tests Asignados a Profesor -->
<div class="mb-6">
    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 transition-colors duration-300">Tests Disponibles para Realizar</h3>
    
    @if($testsAsignados->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($testsAsignados as $test)
                <div class="bg-gradient-to-br 
                         @if($test->estaHabilitado())
                             from-indigo-500 to-indigo-600 dark:from-indigo-600 dark:to-indigo-700
                         @elseif($test->estaCompletado())
                             from-green-500 to-green-600 dark:from-green-600 dark:to-green-700
                         @else
                             from-gray-400 to-gray-500 dark:from-gray-600 dark:to-gray-700
                         @endif
                         rounded-lg shadow-lg 
                         @if($test->estaHabilitado())
                             dark:shadow-indigo-900/30
                         @elseif($test->estaCompletado())
                             dark:shadow-green-900/30
                         @else
                             dark:shadow-gray-900/30
                         @endif
                         p-4 text-center 
                         @if($test->estaHabilitado())
                             transform hover:scale-105 transition-all duration-200
                         @endif">
                    
                    <div class="text-white mb-3">
                        <i class="fas 
                            @if($test->estaCompletado())
                                fa-check-circle
                            @elseif($test->estaHabilitado())
                                fa-clipboard-list
                            @else
                                fa-lock
                            @endif
                            text-3xl mb-2"></i>
                        <h4 class="text-xl font-bold">{{ $testNames[$test->test_numero] ?? 'Test ' . $test->test_numero }}</h4>
                    </div>
                    
                    <div class="text-white/80 dark:text-white/70 text-xs mb-3">
                        <p>Asignado el: {{ $test->fecha_asignacion->format('d/m/Y') }}</p>
                        @if($test->intentos > 0)
                            <p>Intentos: {{ $test->intentos }}</p>
                        @endif
                    </div>
                    
                    <!-- BOTÓN SEGÚN ESTADO -->
                    @if($test->estaHabilitado())
                        <!-- TEST HABILITADO -->
                        <a href="{{ route('profesor.iniciarTest', [$profesor->id, $test->test_numero]) }}"
                           class="w-full bg-white 
                                  @if($test->estaCompletado())
                                      text-green-600 dark:text-green-800 hover:bg-green-50 dark:hover:bg-green-200
                                  @else
                                      text-indigo-600 dark:text-indigo-800 hover:bg-indigo-50 dark:hover:bg-indigo-200
                                  @endif
                                  font-semibold py-2 px-3 rounded-lg 
                                  transition-colors duration-200 flex items-center justify-center space-x-2 text-sm">
                            <i class="fas 
                                @if($test->estaCompletado())
                                    fa-redo-alt
                                @else
                                    fa-play-circle
                                @endif"></i>
                            <span>
                                @if($test->estaCompletado())
                                    Reintentar Test
                                @else
                                    Iniciar Test
                                @endif
                            </span>
                        </a>
                    @elseif($test->estaCompletado())
                        <!-- TEST COMPLETADO Y BLOQUEADO -->
                        <div class="w-full bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300 
                                  font-semibold py-2 px-3 rounded-lg flex items-center justify-center space-x-2 text-sm">
                            <i class="fas fa-check-circle"></i>
                            <span>Completado</span>
                        </div>
                        <p class="text-white/70 text-xs mt-2">
                            Contacta al administrador para reactivar
                        </p>
                    @else
                        <!-- TEST BLOQUEADO -->
                        <div class="w-full bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300 
                                  font-semibold py-2 px-3 rounded-lg flex items-center justify-center space-x-2 text-sm">
                            <i class="fas fa-lock"></i>
                            <span>Bloqueado</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-8 bg-gray-50 dark:bg-gray-700/50 rounded-lg 
                   border border-gray-200 dark:border-gray-700 transition-colors duration-300">
            <i class="fas fa-clipboard-list text-5xl text-gray-300 dark:text-gray-500 mb-3"></i>
            <h4 class="text-lg font-semibold text-gray-600 dark:text-gray-400 mb-2 transition-colors duration-300">
                No tienes tests asignados
            </h4>
            <p class="text-gray-500 dark:text-gray-400 text-sm transition-colors duration-300">
                Contacta con el administrador para que te asignen tests.
            </p>
        </div>
    @endif
</div>

                <!-- Instrucciones -->
                @if($testsAsignados->count() > 0)
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 
                           rounded-lg p-4 transition-colors duration-300">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-yellow-500 dark:text-yellow-400 mt-1 mr-3 transition-colors duration-300"></i>
                        <div>
                            <h4 class="font-semibold text-yellow-800 dark:text-yellow-300 text-sm transition-colors duration-300">
                                Instrucciones
                            </h4>
                            <p class="text-yellow-700 dark:text-yellow-400 text-xs mt-1 transition-colors duration-300">
                                • Haz clic en "Iniciar Test" para comenzar con la evaluación.<br>
                                • Cada test debe completarse en una sola sesión.<br>
                                • Asegúrate de tener una conexión estable a internet.
                            </p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </main>
    </div>

    <script>
        function iniciarTest(testNumero) {
            if (confirm(`¿Estás seguro de que quieres iniciar el Test ${testNumero}?`)) {
                window.location.href = `/test/profesor/${testNumero}`;
            }
        }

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
            
            // Animación de entrada para las tarjetas
            const testCards = document.querySelectorAll('.bg-gradient-to-br');
            testCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('animate-fade-in-up');
            });
        });
    </script>

    <style>
        :root {
            color-scheme: light dark;
        }
        
        /* Transiciones suaves para cambios de tema */
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease, 
                       color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
        }
        
       
        /* Mejora para botones en modo oscuro */
        .dark button:hover {
            transform: translateY(-1px);
        }
        
        /* Efecto de pulso para los botones al hacer hover */
        button {
            position: relative;
            overflow: hidden;
        }
        
        button::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }
        
        button:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }
        
        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            20% {
                transform: scale(25, 25);
                opacity: 0.3;
            }
            100% {
                opacity: 0;
                transform: scale(40, 40);
            }
        }
    </style>
</x-app-layout>