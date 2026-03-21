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
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-gray-100 transition-colors duration-300">Gestión de Profesores</h2>
                </div>

                <!-- Asegúrate que esta ruta coincida con tu controlador -->
                <form method="GET" action="{{ route('psicoprofe.index') }}" class="mb-4">
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input name="numero_empleado" type="text" placeholder="Buscar por número de empleado"
                               value="{{ request('numero_empleado') }}"
                               class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg w-full text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-300" />
                        
                        <div class="flex gap-2 w-full sm:w-auto">
                            <button type="submit" 
                                    class="px-4 py-2 bg-gray-600 dark:bg-gray-700 text-white rounded-lg w-full sm:w-auto text-sm sm:text-base hover:bg-gray-700 dark:hover:bg-gray-600 transition-colors duration-300 flex items-center justify-center">
                                <i class="fas fa-search mr-1"></i>Buscar
                            </button>
                            
                            @if(request('numero_empleado'))
                                <button type="button" onclick="clearSearch()"
                                        class="px-4 py-2 bg-yellow-500 dark:bg-yellow-600 text-white rounded-lg w-full sm:w-auto text-sm sm:text-base hover:bg-yellow-600 dark:hover:bg-yellow-500 transition-colors duration-300 flex items-center justify-center">
                                    <i class="fas fa-times mr-1"></i>Limpiar
                                </button>
                            @endif
                        </div>
                    </div>
                    
                    @if(request('numero_empleado'))
                        <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            <i class="fas fa-info-circle mr-1"></i>
                            Mostrando resultados para: "<span class="font-medium">{{ request('numero_empleado') }}</span>"
                        </div>
                    @endif
                </form>

                {{-- VISTA PARA MÓVIL - Tarjetas --}}
                <div class="block md:hidden space-y-3">
                    @forelse($profesores as $profesor)
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 shadow-sm dark:shadow-gray-900/30 transition-colors duration-300">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="font-semibold text-gray-900 dark:text-gray-100 transition-colors duration-300">{{ $profesor->nombre }} {{ $profesor->apellido_paterno }} {{ $profesor->apellido_materno }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 transition-colors duration-300">{{ $profesor->numero_empleado }}</p>
                                </div>
                                <span class="px-2 py-1 rounded-full text-xs font-medium transition-colors duration-300
                                    {{ $profesor->estado == 'activo' 
                                        ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' 
                                        : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' }}">
                                    {{ $profesor->estado }}
                                </span>
                            </div>
                            
                            <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400 mb-3 transition-colors duration-300">
                                <div class="flex items-center">
                                    <i class="fas fa-envelope mr-2 text-gray-400 dark:text-gray-500"></i>
                                    <span class="truncate">{{ $profesor->correo }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-birthday-cake mr-2 text-gray-400 dark:text-gray-500"></i>
                                    <span>{{ optional($profesor->fecha_nacimiento)->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            
                            <div class="flex justify-end space-x-2 pt-2 border-t border-gray-100 dark:border-gray-700">
                                <a href="{{ route('psicoprofe.show', $profesor) }}" 
                                   class="px-3 py-1 bg-blue-600 dark:bg-blue-700 text-white rounded text-sm hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors duration-300">
                                    <i class="fas fa-eye mr-1"></i>Ver
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500 dark:text-gray-400 transition-colors duration-300">
                            <i class="fas fa-chalkboard-teacher text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                            <p>No hay profesores registrados</p>
                            @if(request('numero_empleado'))
                                <p class="text-sm mt-2">Intenta con otros criterios de búsqueda</p>
                            @endif
                        </div>
                    @endforelse
                </div>

                {{-- VISTA PARA DESKTOP - Tabla --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full table-auto border-collapse min-w-[700px] text-sm">
                        <thead class="bg-gray-200 dark:bg-gray-700 transition-colors duration-300">
                            <tr>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">Nombre Completo</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">Correo</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">Núm. Empleado</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">Estado</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">F. Nacimiento</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 transition-colors duration-300">
                            @forelse($profesores as $profesor)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-300">
                                    <td class="p-3">
                                        <div class="font-medium text-gray-900 dark:text-gray-100 transition-colors duration-300">{{ $profesor->nombre }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400 transition-colors duration-300">{{ $profesor->apellido_paterno }} {{ $profesor->apellido_materno }}</div>
                                    </td>
                                    <td class="p-3 text-gray-900 dark:text-gray-300 transition-colors duration-300">{{ $profesor->correo }}</td>
                                    <td class="p-3 font-mono text-gray-900 dark:text-gray-300 transition-colors duration-300">{{ $profesor->numero_empleado }}</td>
                                    <td class="p-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-medium transition-colors duration-300
                                            {{ $profesor->estado == 'activo' 
                                                ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' 
                                                : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' }}">
                                            {{ $profesor->estado }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-gray-900 dark:text-gray-300 transition-colors duration-300">{{ optional($profesor->fecha_nacimiento)->format('d/m/Y') }}</td>
                                    <td class="p-3">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('psicoprofe.show', $profesor) }}"
                                               class="px-3 py-1 bg-blue-600 dark:bg-blue-700 text-white rounded text-sm hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors duration-300" 
                                               title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>                                    
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-gray-500 dark:text-gray-400 transition-colors duration-300">
                                        <i class="fas fa-chalkboard-teacher text-3xl mb-2 text-gray-300 dark:text-gray-600"></i>
                                        <p>No hay profesores registrados</p>
                                        @if(request('numero_empleado'))
                                            <p class="text-sm mt-2">Intenta con otros criterios de búsqueda</p>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $profesores->links() }}
                </div>
            </div>
        </main>
    </div>

    <script>
        // Función para limpiar la búsqueda
        function clearSearch() {
            // Redirigir a la página sin parámetros de búsqueda
            window.location.href = "{{ route('psicoprofe.index') }}";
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
        });
        
    </script>

    <!-- Agregar Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            color-scheme: light dark;
        }
        
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }
        
        /* Estilo para el botón de limpiar */
        @media (max-width: 640px) {
            .flex-col .flex {
                flex-direction: column;
            }
            
            .flex-col .flex button {
                width: 100%;
            }
        }
    </style>
</x-app-layout>