<x-app-layout>
    @php
        $hideSidebar = Route::is('profile.edit');
        
        $testNames = [
            'test_tmms24' => 'TMMS-24 (Test de Inteligencia Emocional)',
            'test_terman' => 'Terman-Merrill',
            'test_bigfive' => 'Big Five (Los 5 Grandes Factores de Personalidad)',
        ];
    @endphp

    <div class="flex">
        @unless($hideSidebar)
            <x-sidebar />
        @endunless

        <main class="ml-0 lg:ml-64 flex-1 p-3 sm:p-4 md:p-6 bg-gray-100 dark:bg-gray-900 transition-colors duration-300">
            <div class="bg-white dark:bg-gray-800 p-3 sm:p-4 md:p-6 rounded-lg shadow-md dark:shadow-gray-700/30 transition-colors duration-300">
                <!-- Header -->
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-gray-100 flex-1 mb-4 lg:mb-0 transition-colors duration-300">
                        Alumno: {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }} {{ $alumno->nombre }}
                    </h2>
                    <div class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
                        <div class="flex gap-2">
                            <a href="{{ route('alumnos.index') }}" 
                               class="px-3 py-2 bg-gray-500 dark:bg-gray-700 text-white rounded-lg text-sm hover:bg-gray-600 dark:hover:bg-gray-600 transition-colors duration-300 flex items-center justify-center flex-1">
                                <i class="fas fa-arrow-left mr-1"></i>Volver
                            </a>         
                            <a href="{{ route('alumnos.edit', $alumno) }}" 
                               class="px-3 py-2 bg-yellow-500 dark:bg-yellow-600 text-white rounded-lg text-sm hover:bg-yellow-600 dark:hover:bg-yellow-700 transition-colors duration-300 flex items-center justify-center flex-1">
                                <i class="fas fa-edit mr-1"></i>Editar
                            </a>
                        </div>
                        <form id="delete-{{ $alumno->id }}" action="{{ route('alumnos.destroy', $alumno) }}" method="POST" class="w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDelete('delete-{{ $alumno->id }}')" 
                                    class="w-full px-3 py-2 bg-red-600 dark:bg-red-700 text-white rounded-lg text-sm hover:bg-red-700 dark:hover:bg-red-600 transition-colors duration-300 flex items-center justify-center">
                                <i class="fas fa-user-times mr-1"></i>Dar de baja
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Información del Alumno -->
                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 mb-6 transition-colors duration-300">
                    <h3 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-100 transition-colors duration-300">Información Personal</h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-32 transition-colors duration-300">Nombre:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 transition-colors duration-300">{{ $alumno->nombre }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-32 transition-colors duration-300">Apellido Paterno:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 transition-colors duration-300">{{ $alumno->apellido_paterno }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-32 transition-colors duration-300">Apellido Materno:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 transition-colors duration-300">{{ $alumno->apellido_materno }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-32 transition-colors duration-300">Correo:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 break-all transition-colors duration-300">{{ $alumno->correo }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-32 transition-colors duration-300">Matrícula:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 font-mono transition-colors duration-300">{{ $alumno->matricula }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-32 transition-colors duration-300">Estado:</dt>
                            <dd class="mt-1 sm:mt-0">
                                <span class="px-2 py-1 rounded-full text-xs font-medium transition-colors duration-300
                                    {{ $alumno->estado == 'activo' 
                                        ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' 
                                        : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' }}">
                                    {{ $alumno->estado }}
                                </span>
                            </dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-32 transition-colors duration-300">Fecha Nac.:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 transition-colors duration-300">{{ optional($alumno->fecha_nacimiento)->format('d/m/Y') }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-32 transition-colors duration-300">Descripción:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 transition-colors duration-300">{{ $alumno->descripcion ?? 'Sin descripción' }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-32 transition-colors duration-300">Carrera:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 transition-colors duration-300">{{ $alumno->carrera->descripcion ?? 'Sin carrera asignada' }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- SECCIÓN: Tests Asignados -->
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 sm:p-6 transition-colors duration-300">
                    <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-gray-100 transition-colors duration-300">Tests Asignados</h3>

                    <!-- MENSAJES -->
                    @if(session('success'))
                        <div class="bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 px-4 py-2 rounded-lg mb-3 text-sm transition-colors duration-300">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300 px-4 py-2 rounded-lg mb-3 text-sm transition-colors duration-300">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- FORMULARIO PARA ASIGNAR TEST -->
<form action="{{ route('alumnos.tests.store', $alumno->id) }}" method="POST" 
      class="flex flex-col sm:flex-row gap-3 mb-6">
    @csrf

    <div class="flex-1">
        <div class="relative">
            <select name="test_numero"
                    class="w-full border border-gray-300 dark:border-gray-600 rounded-lg p-3 text-sm 
                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                           transition-colors duration-300 appearance-none 
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 pr-10">

                <option value="" disabled selected>Selecciona un test</option>

                @foreach ($testNames as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach

            </select>

            <div class="pointer-events-none absolute inset-y-0 right-0 
                        flex items-center px-2 text-gray-700 dark:text-gray-300">
                <i class="fas fa-chevron-down text-sm"></i>
            </div>
        </div>
    </div>

    <div class="flex items-end">
        <button type="submit"
                class="bg-blue-600 dark:bg-blue-700 text-white px-4 py-3 rounded-lg text-sm 
                       hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors duration-300
                       sm:w-auto w-full flex items-center justify-center">
            <i class="fas fa-plus mr-2"></i>Aplicar Test
        </button>
    </div>
</form>

<!-- TABLA DE TESTS - VISTA MÓVIL -->
<div class="block md:hidden space-y-3">
    @forelse ($alumno->tests as $test)
        <div class="bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-700 rounded-lg p-4 transition-colors duration-300">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <span class="font-semibold text-gray-700 dark:text-gray-300 transition-colors duration-300">
                        {{ $testNames[$test->test_numero] ?? strtoupper($test->test_numero) }}
                    </span>
                    
                    <!-- BADGE DE ESTADO -->
                    <div class="mt-1">
                        @if($test->estaCompletado())
                            @if($test->puede_reintentar)
                                <span class="inline-block px-2 py-1 text-xs bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded">
                                    ✅ Completado (Puede reintentar)
                                </span>
                            @else
                                <span class="inline-block px-2 py-1 text-xs bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 rounded">
                                    ✅ Completado
                                </span>
                            @endif
                        @elseif($test->estaPendiente())
                            <span class="inline-block px-2 py-1 text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded">
                                🔄 Pendiente
                            </span>
                        @else
                            <span class="inline-block px-2 py-1 text-xs bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded">
                                ⛔ Bloqueado
                            </span>
                        @endif
                    </div>
                </div>
                
                <span class="text-xs text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 px-2 py-1 rounded transition-colors duration-300">
                    {{ $test->fecha_asignacion->format('d/m/Y') }}
                </span>
            </div>
            
            <!-- INFO ADICIONAL -->
            <div class="text-xs text-gray-600 dark:text-gray-400 mb-3">
                @if($test->intentos > 0)
                    <p>Intentos: {{ $test->intentos }}</p>
                    @if($test->ultimo_intento)
                        <p>Último: {{ $test->ultimo_intento->format('d/m/Y H:i') }}</p>
                    @endif
                @endif
            </div>
            
            <!-- BOTONES DE ACCIÓN -->
            <div class="flex flex-wrap gap-2 pt-2 border-t border-gray-200 dark:border-gray-600">
                <!-- BOTÓN VER -->
                <a href="{{ route('psico.test.resultados', ['alumno' => $alumno->id, 'testId' => $test->id]) }}"
                   class="flex-1 px-3 py-2 bg-blue-500 dark:bg-blue-600 text-white rounded text-sm text-center hover:bg-blue-600 dark:hover:bg-blue-500 transition-colors duration-300 flex items-center justify-center">
                    <i class="fas fa-eye mr-1"></i>Ver
                </a>
                
                <!-- BOTÓN HABILITAR (solo si está bloqueado) -->
                @if($test->estaBloqueado())
                    <form action="{{ route('alumnos.tests.habilitar', [$alumno->id, $test->id]) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" 
                                class="w-full px-3 py-2 bg-green-600 dark:bg-green-700 text-white rounded text-sm hover:bg-green-700 dark:hover:bg-green-600 transition-colors duration-300 flex items-center justify-center">
                            <i class="fas fa-check-circle mr-1"></i>Habilitar
                        </button>
                    </form>
                @endif
                
                <!-- BOTÓN DESHABILITAR (solo si está pendiente o puede reintentar) -->
                @if($test->estaPendiente() || $test->puede_reintentar)
                    <form action="{{ route('alumnos.tests.deshabilitar', [$alumno->id, $test->id]) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" 
                                class="w-full px-3 py-2 bg-yellow-600 dark:bg-yellow-700 text-white rounded text-sm hover:bg-yellow-700 dark:hover:bg-yellow-600 transition-colors duration-300 flex items-center justify-center">
                            <i class="fas fa-ban mr-1"></i>Deshabilitar
                        </button>
                    </form>
                @endif
                
                <!-- BOTÓN REACTIVAR (solo si está completado y no puede reintentar) -->
                @if($test->estaCompletado() && !$test->puede_reintentar)
                    <form action="{{ route('alumnos.tests.reactivar', [$alumno->id, $test->id]) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" 
                                class="w-full px-3 py-2 bg-purple-600 dark:bg-purple-700 text-white rounded text-sm hover:bg-purple-700 dark:hover:bg-purple-600 transition-colors duration-300 flex items-center justify-center">
                            <i class="fas fa-redo-alt mr-1"></i>Reactivar
                        </button>
                    </form>
                @endif
                
                <!-- BOTÓN ELIMINAR -->
                <form action="{{ route('alumnos.tests.destroy', [$alumno->id, $test->id]) }}" method="POST" class="flex-1" onsubmit="return confirm('¿Eliminar esta asignación?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full px-3 py-2 bg-red-600 dark:bg-red-700 text-white rounded text-sm hover:bg-red-700 dark:hover:bg-red-600 transition-colors duration-300 flex items-center justify-center">
                        <i class="fas fa-trash mr-1"></i>Eliminar
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="text-center py-8 text-gray-500 dark:text-gray-400 transition-colors duration-300">
            <i class="fas fa-clipboard-list text-3xl mb-2 text-gray-300 dark:text-gray-600"></i>
            <p class="text-sm">No hay tests asignados</p>
        </div>
    @endforelse
</div>

<!-- TABLA DE TESTS - VISTA DESKTOP -->
<div class="hidden md:block overflow-x-auto">
    <table class="w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-sm transition-colors duration-300">
        <thead class="bg-gray-100 dark:bg-gray-700 transition-colors duration-300">
            <tr>
                <th class="py-3 px-4 border dark:border-gray-600 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase transition-colors duration-300">#</th>
                <th class="py-3 px-4 border dark:border-gray-600 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase transition-colors duration-300">Test</th>
                <th class="py-3 px-4 border dark:border-gray-600 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase transition-colors duration-300">Estado</th>
                <th class="py-3 px-4 border dark:border-gray-600 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase transition-colors duration-300">Intentos</th>
                <th class="py-3 px-4 border dark:border-gray-600 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase transition-colors duration-300">Último Intento</th>
                <th class="py-3 px-4 border dark:border-gray-600 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase transition-colors duration-300">Fecha Asignación</th>
                <th class="py-3 px-4 border dark:border-gray-600 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase transition-colors duration-300">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($alumno->tests as $test)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-300">
                    <td class="py-3 px-4 border dark:border-gray-600 text-gray-900 dark:text-gray-100 transition-colors duration-300">{{ $loop->iteration }}</td>
                    <td class="py-3 px-4 border dark:border-gray-600 font-semibold text-gray-800 dark:text-gray-200 transition-colors duration-300">
                        {{ $testNames[$test->test_numero] ?? strtoupper($test->test_numero) }}
                    </td>
                    <td class="py-3 px-4 border dark:border-gray-600">
                        @if($test->estaCompletado())
                            @if($test->puede_reintentar)
                                <span class="inline-block px-2 py-1 text-xs bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded">
                                    ✅ Completado (Puede reintentar)
                                </span>
                            @else
                                <span class="inline-block px-2 py-1 text-xs bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 rounded">
                                    ✅ Completado
                                </span>
                            @endif
                        @elseif($test->estaPendiente())
                            <span class="inline-block px-2 py-1 text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded">
                                🔄 Pendiente
                            </span>
                        @else
                            <span class="inline-block px-2 py-1 text-xs bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded">
                                ⛔ Bloqueado
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4 border dark:border-gray-600 text-center text-gray-600 dark:text-gray-400 transition-colors duration-300">
                        {{ $test->intentos }}
                    </td>
                    <td class="py-3 px-4 border dark:border-gray-600 text-gray-600 dark:text-gray-400 transition-colors duration-300">
                        {{ $test->ultimo_intento ? $test->ultimo_intento->format('d/m/Y H:i') : 'N/A' }}
                    </td>
                    <td class="py-3 px-4 border dark:border-gray-600 text-gray-600 dark:text-gray-400 transition-colors duration-300">
                        {{ $test->fecha_asignacion->format('d/m/Y') }}
                    </td>
                    <td class="py-3 px-4 border dark:border-gray-600">
                        <div class="flex space-x-2">
                            <!-- BOTÓN VER -->
                            <a href="{{ route('psico.test.resultados', ['alumno' => $alumno->id, 'testId' => $test->id]) }}" 
                               class="px-3 py-2 bg-blue-500 dark:bg-blue-600 text-white rounded text-sm hover:bg-blue-600 dark:hover:bg-blue-500 transition-colors duration-300 flex items-center" 
                               title="Ver">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            <!-- BOTÓN HABILITAR -->
                            @if($test->estaBloqueado())
                                <form action="{{ route('alumnos.tests.habilitar', [$alumno->id, $test->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="px-3 py-2 bg-green-600 dark:bg-green-700 text-white rounded text-sm hover:bg-green-700 dark:hover:bg-green-600 transition-colors duration-300 flex items-center" 
                                            title="Habilitar">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                </form>
                            @endif
                            
                            <!-- BOTÓN DESHABILITAR -->
                            @if($test->estaPendiente() || $test->puede_reintentar)
                                <form action="{{ route('alumnos.tests.deshabilitar', [$alumno->id, $test->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="px-3 py-2 bg-yellow-600 dark:bg-yellow-700 text-white rounded text-sm hover:bg-yellow-700 dark:hover:bg-yellow-600 transition-colors duration-300 flex items-center" 
                                            title="Deshabilitar">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                </form>
                            @endif
                            
                            <!-- BOTÓN REACTIVAR -->
                            @if($test->estaCompletado() && !$test->puede_reintentar)
                                <form action="{{ route('alumnos.tests.reactivar', [$alumno->id, $test->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="px-3 py-2 bg-purple-600 dark:bg-purple-700 text-white rounded text-sm hover:bg-purple-700 dark:hover:bg-purple-600 transition-colors duration-300 flex items-center" 
                                            title="Reactivar">
                                        <i class="fas fa-redo-alt"></i>
                                    </button>
                                </form>
                            @endif
                            
                            <!-- BOTÓN ELIMINAR -->
                            <form action="{{ route('alumnos.tests.destroy', [$alumno->id, $test->id]) }}" method="POST" onsubmit="return confirm('¿Eliminar esta asignación?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="px-3 py-2 bg-red-600 dark:bg-red-700 text-white rounded text-sm hover:bg-red-700 dark:hover:bg-red-600 transition-colors duration-300 flex items-center" 
                                        title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-6 text-gray-500 dark:text-gray-400 transition-colors duration-300">
                        <i class="fas fa-clipboard-list text-2xl mb-2 text-gray-300 dark:text-gray-600"></i>
                        <p>No hay tests asignados</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function confirmDelete(formId) {
            if (confirm('¿Seguro que deseas dar de baja este alumno?')) {
                document.getElementById(formId).submit();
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
        });
    </script>

    <!-- Agregar Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Estilos adicionales para modo oscuro -->
    <style>
        :root {
            color-scheme: light dark;
        }
        
        /* Transiciones suaves para cambios de tema */
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease;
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
        
        /* Mejora para bordes en modo oscuro */
        .dark table.border, 
        .dark th.border, 
        .dark td.border {
            border-color: #4b5563; /* gray-600 */
        }
    </style>
</x-app-layout>