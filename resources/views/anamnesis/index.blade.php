<x-app-layout>
    @php
        $hideSidebar = Route::is('profile.edit') || Route::is('user.edit') || Route::is('profile.update');
    @endphp

    <div class="flex">
        @unless($hideSidebar)
            <x-sidebar />
        @endunless
        
        <main class="ml-0 lg:ml-64 flex-1 p-3 sm:p-4 md:p-6 bg-gray-100 dark:bg-gray-900 min-h-screen transition-colors duration-300">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 transition-colors duration-300">
                <!-- Header Responsive -->
                <div class="px-4 sm:px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <div class="mb-3 sm:mb-0">
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-gray-100 transition-colors duration-300">
                                Historial de Anamnesis
                            </h2>
                            <p class="text-gray-600 dark:text-gray-400 mt-1 text-sm sm:text-base transition-colors duration-300">
                                Alumno: <span class="font-semibold dark:text-gray-300">{{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}</span>
                                | Matrícula: <span class="font-medium dark:text-gray-300">{{ $alumno->matricula }}</span>
                            </p>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                            <a href="{{ route('psico.show', $alumno->id) }}" 
                               class="px-4 py-2 bg-gray-500 dark:bg-gray-700 text-white rounded-md hover:bg-gray-600 dark:hover:bg-gray-600 
                                      transition-colors duration-300 text-sm flex items-center justify-center w-full sm:w-auto">
                                <i class="fas fa-arrow-left mr-2"></i>Volver al Alumno
                            </a>
                            <a href="{{ route('anamnesis.create', $alumno->id) }}" 
                               class="px-4 py-2 bg-blue-600 dark:bg-blue-700 text-white rounded-md hover:bg-blue-700 dark:hover:bg-blue-600 
                                      transition-colors duration-300 text-sm flex items-center justify-center w-full sm:w-auto">
                                <i class="fas fa-plus mr-2"></i>Nuevo Cuestionario
                            </a>
                        </div>
                    </div>

                    <!-- Filtros de ordenación -->
                    <div class="mt-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 bg-gray-50 dark:bg-gray-900/30 p-3 sm:p-4 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-sort mr-2 text-gray-600 dark:text-gray-400"></i>
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Ordenar por fecha:</span>
                        </div>
                        
                        <div class="flex flex-wrap gap-2">
                            <form method="GET" class="flex items-center gap-2">
                                <!-- Filtro por más recientes -->
                                <button type="submit" name="orden" value="recientes"
                                        class="px-3 sm:px-4 py-2 rounded-md text-sm font-medium transition-colors duration-300 flex items-center
                                               {{ $orden == 'recientes' ? 
                                                  'bg-blue-600 text-white hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600' : 
                                                  'bg-gray-200 text-gray-700 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600' }}">
                                    @if($orden == 'recientes')
                                        <i class="fas fa-check-circle mr-2"></i>
                                    @else
                                        <i class="fas fa-sort-amount-down mr-2"></i>
                                    @endif
                                    Más recientes
                                </button>
                                
                                <!-- Filtro por más antiguas -->
                                <button type="submit" name="orden" value="antiguas"
                                        class="px-3 sm:px-4 py-2 rounded-md text-sm font-medium transition-colors duration-300 flex items-center
                                               {{ $orden == 'antiguas' ? 
                                                  'bg-blue-600 text-white hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600' : 
                                                  'bg-gray-200 text-gray-700 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600' }}">
                                    @if($orden == 'antiguas')
                                        <i class="fas fa-check-circle mr-2"></i>
                                    @else
                                        <i class="fas fa-sort-amount-up mr-2"></i>
                                    @endif
                                    Más antiguas
                                </button>
                                
                                <!-- Botón para limpiar filtros -->
                                @if(request()->has('orden'))
                                    <a href="{{ route('anamnesis.index', $alumno->id) }}" 
                                       class="px-3 sm:px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-md 
                                              hover:bg-gray-400 dark:hover:bg-gray-500 transition-colors duration-300 text-sm flex items-center">
                                        <i class="fas fa-times mr-2"></i>Limpiar
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Contenido -->
                <div class="p-4 sm:p-6">
                    @if($anamnesis->count() > 0)
                        <!-- Indicador del filtro activo -->
                        <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div class="flex items-center">
                                    <i class="fas fa-info-circle text-blue-600 dark:text-blue-400 mr-2"></i>
                                    <span class="text-sm text-blue-700 dark:text-blue-300">
                                        Mostrando {{ $anamnesis->count() }} cuestionario(s) 
                                        ordenados por {{ $orden == 'recientes' ? 'más recientes primero' : 'más antiguos primero' }}
                                    </span>
                                </div>
                                
                                <!-- Badge del orden actual -->
                                <div>
                                    @if($orden == 'recientes')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                                            <i class="fas fa-sort-amount-down mr-1"></i> Más recientes
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                                            <i class="fas fa-sort-amount-up mr-1"></i> Más antiguas
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Tabla para Desktop (hidden en móvil) -->
                        <div class="hidden md:block overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Fecha Cuestionario
                                            @if($orden == 'recientes')
                                                <i class="fas fa-arrow-down ml-1 text-blue-600 dark:text-blue-400 text-xs"></i>
                                            @else
                                                <i class="fas fa-arrow-up ml-1 text-blue-600 dark:text-blue-400 text-xs"></i>
                                            @endif
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Curso Actual
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Repitencia
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Edad al momento
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Fecha Creación
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($anamnesis as $item)
                                        @php
                                            $edadAlMomento = $alumno->fecha_nacimiento 
                                                ? $alumno->fecha_nacimiento->diff($item->fecha_cuestionario)->y 
                                                : null;
                                        @endphp
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    {{ $item->fecha_cuestionario->format('d/m/Y') }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900 dark:text-gray-300">{{ $item->curso_actual ?? 'No especificado' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                    {{ $item->repitencia == 'si' ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' : 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' }}">
                                                    {{ $item->repitencia == 'si' ? 'SÍ' : 'NO' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                                {{ $edadAlMomento ? $edadAlMomento . ' años' : 'N/A' }}
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                                {{ $item->created_at->format('d/m/Y H:i') }}
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('anamnesis.show', $item->id) }}" 
                                                       class="text-blue-600 dark:text-blue-400 hover:text-blue-900 dark:hover:text-blue-300 flex items-center"
                                                       title="Ver cuestionario">
                                                        <i class="fas fa-eye mr-1 text-sm"></i>Ver
                                                    </a>
                                                    
                                                    <!-- <a href="{{ route('anamnesis.edit', $item->id) }}" 
                                                       class="text-yellow-600 dark:text-yellow-500 hover:text-yellow-900 dark:hover:text-yellow-400 flex items-center"
                                                       title="Editar cuestionario">
                                                        <i class="fas fa-edit mr-1 text-sm"></i>Editar
                                                    </a> -->
                                                    <form action="{{ route('anamnesis.destroy', $item->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                onclick="return confirm('¿Estás seguro de eliminar este cuestionario?')"
                                                                class="text-red-600 dark:text-red-500 hover:text-red-900 dark:hover:text-red-400 flex items-center"
                                                                title="Eliminar cuestionario">
                                                            <i class="fas fa-trash mr-1 text-sm"></i>Eliminar
                                                        </button>
                                                    </form>
                                                   
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Tarjetas para Móvil (hidden en desktop) -->
                        <div class="md:hidden space-y-4">
                            @foreach($anamnesis as $item)
                                @php
                                    $edadAlMomento = $alumno->fecha_nacimiento 
                                        ? $alumno->fecha_nacimiento->diff($item->fecha_cuestionario)->y 
                                        : null;
                                @endphp
                                
                                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm p-4 hover:shadow-md transition-shadow duration-200">
                                    <!-- Header de la tarjeta -->
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <h3 class="font-medium text-gray-900 dark:text-gray-100">
                                                {{ $item->fecha_cuestionario->format('d/m/Y') }}
                                            </h3>
                                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                                Creado: {{ $item->created_at->format('d/m/Y H:i') }}
                                            </p>
                                        </div>
                                        <!-- en las tarjetas que se muestra en el fon no se ve esa mamada asi que se quita alch como ve mijo hijo de su puta madre-->
                                        <!-- <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $item->repitencia == 'si' ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' : 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' }}">
                                            {{ $item->repitencia == 'si' ? 'SÍ' : 'NO' }}
                                        </span> -->
                                    </div>

                                    <!-- Contenido de la tarjeta -->
                                    <div class="space-y-2 mb-4">
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">Curso actual</p>
                                                <p class="text-sm text-gray-900 dark:text-gray-300 font-medium">
                                                    {{ $item->curso_actual ?? 'No especificado' }}
                                                </p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">Edad al momento</p>
                                                <p class="text-sm text-gray-900 dark:text-gray-300 font-medium">
                                                    {{ $edadAlMomento ? $edadAlMomento . ' años' : 'N/A' }}
                                                </p>
                                            </div>
                                        </div>
                                        
                                        @if($item->repitencia == 'si')
                                            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-100 dark:border-yellow-800 rounded p-2">
                                                <p class="text-xs text-yellow-700 dark:text-yellow-300">
                                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                                    Repitió: {{ $item->repitencia_curso ?? 'Curso no especificado' }}
                                                    @if($item->repitencia_anio)
                                                        en {{ $item->repitencia_anio }}
                                                    @endif
                                                </p>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Acciones en la tarjeta -->
                                    <div class="flex justify-between items-center pt-3 border-t border-gray-100 dark:border-gray-700">
                                        <div class="flex space-x-3">
                                            <a href="{{ route('anamnesis.show', $item->id) }}" 
                                               class="inline-flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium">
                                                <i class="fas fa-eye mr-1 text-xs"></i>Ver
                                            </a>
                                            
                                            <!-- <a href="{{ route('anamnesis.edit', $item->id) }}" 
                                               class="inline-flex items-center text-yellow-600 dark:text-yellow-500 hover:text-yellow-800 dark:hover:text-yellow-300 text-sm font-medium">
                                                <i class="fas fa-edit mr-1 text-xs"></i>Editar
                                            </a> -->
                                            <!-- <form action="{{ route('anamnesis.destroy', $item->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        onclick="return confirm('¿Estás seguro de eliminar este cuestionario?')"
                                                        class="inline-flex items-center text-red-600 dark:text-red-500 hover:text-red-800 dark:hover:text-red-300 text-sm font-medium">
                                                    <i class="fas fa-trash mr-1 text-xs"></i>Eliminar
                                                </button>
                                            </form> -->
                                           
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            ID: {{ $item->id }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                       

                        
                    @else
                        <!-- Estado vacío -->
                        <div class="text-center py-8 sm:py-12">
                            <i class="fas fa-file-alt text-gray-400 dark:text-gray-600 text-4xl sm:text-5xl mb-4"></i>
                            <h3 class="mt-4 text-lg sm:text-xl font-medium text-gray-900 dark:text-gray-100">No hay cuestionarios de anamnesis</h3>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                No se han registrado cuestionarios de anamnesis para este alumno.
                            </p>
                            <div class="mt-6">
                                <a href="{{ route('anamnesis.create', $alumno->id) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-blue-600 dark:bg-blue-700 text-white rounded-md 
                                          hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors duration-300 text-sm">
                                    <i class="fas fa-plus mr-2"></i>Crear primer cuestionario
                                </a>
                            </div>
                        </div>
                    @endif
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

            // Mostrar mensaje cuando cambia el filtro
            const filterButtons = document.querySelectorAll('button[name="orden"]');
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const orden = this.value;
                    const ordenText = orden === 'recientes' ? 'más recientes' : 'más antiguas';
                    
                    // Opcional: Mostrar un mensaje toast
                    showToast(`Ordenando por ${ordenText} primero...`);
                });
            });

            // Función para mostrar toast (opcional)
            function showToast(message) {
                // Crear elemento toast si no existe
                let toast = document.getElementById('toast-notification');
                if (!toast) {
                    toast = document.createElement('div');
                    toast.id = 'toast-notification';
                    toast.className = 'fixed bottom-4 right-4 bg-gray-800 text-white px-4 py-3 rounded-lg shadow-lg opacity-0 transform translate-y-4 transition-all duration-300 z-50';
                    document.body.appendChild(toast);
                }
                
                // Configurar mensaje
                toast.innerHTML = `
                    <div class="flex items-center">
                        <i class="fas fa-sync-alt mr-2 animate-spin"></i>
                        <span>${message}</span>
                    </div>
                `;
                
                // Mostrar toast
                setTimeout(() => {
                    toast.classList.remove('opacity-0', 'translate-y-4');
                    toast.classList.add('opacity-100', 'translate-y-0');
                }, 10);
                
                // Ocultar después de 2 segundos
                setTimeout(() => {
                    toast.classList.remove('opacity-100', 'translate-y-0');
                    toast.classList.add('opacity-0', 'translate-y-4');
                }, 2000);
            }
        });
    </script>

    <!-- Estilos para modo oscuro/claro -->
    <style>
        :root {
            color-scheme: light dark;
        }
        
        /* Transiciones suaves para cambios de tema */
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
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
        
        /* Animación para tarjetas */
        .card-hover {
            transition: all 0.2s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .dark .card-hover:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        
        /* Estilos para los botones de filtro activos */
        .filter-btn-active {
            position: relative;
        }
        
        .filter-btn-active::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background-color: currentColor;
            border-radius: 2px;
        }
        
        /* Mejoras de accesibilidad para tarjetas */
        .card-link {
            position: relative;
        }
        
        .card-link:focus {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }
        
        /* Estilos específicos para mejor legibilidad en móvil */
        @media (max-width: 640px) {
            .mobile-card {
                margin-bottom: 1rem;
            }
            
            .mobile-card:last-child {
                margin-bottom: 0;
            }
            
            /* Asegurar que los botones de filtro sean fáciles de tocar */
            button[name="orden"] {
                min-height: 44px;
            }
        }
        
        /* Estilos para el toast */
        #toast-notification {
            max-width: 300px;
        }
        
        /* Soporte para preferencia de movimiento reducido */
        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
                animation: none !important;
            }
            
            .card-hover:hover {
                transform: none;
            }
            
            .animate-spin {
                animation: none;
            }
        }
    </style>
</x-app-layout>