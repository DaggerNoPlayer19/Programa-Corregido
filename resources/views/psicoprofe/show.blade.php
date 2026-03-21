<x-app-layout>
    @php
        $hideSidebar = Route::is('profile.edit') || Route::is('user.edit') || Route::is('profile.update');
    @endphp

    <div class="flex">
        @unless($hideSidebar)
            <x-sidebar />
        @endunless

        <main class="ml-0 lg:ml-64 flex-1 p-3 sm:p-4 md:p-6 bg-gray-100 dark:bg-gray-900 min-h-screen transition-all duration-300">
            <div class="bg-white dark:bg-gray-800 p-3 sm:p-4 md:p-6 rounded-lg shadow-md dark:shadow-gray-700/30 transition-colors duration-300">
                <!-- Header -->
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-3 mb-4">
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-gray-100 transition-colors duration-300">
                            Profesor: {{ $profesor->nombre }} {{ $profesor->apellido_paterno }}
                        </h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 transition-colors duration-300">
                            Número de empleado: {{ $profesor->numero_empleado }} | 
                            @if(isset($profesor->departamento))
                                Departamento: {{ $profesor->departamento }} | 
                            @endif
                            Estado: 
                            <span class="px-2 py-1 rounded-full text-xs font-medium 
                                {{ $profesor->estado == 'activo' 
                                    ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' 
                                    : 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' }}">
                                {{ $profesor->estado ?? 'activo' }}
                            </span>
                        </p>
                    </div>
                    <div class="w-full lg:w-auto">
                        <a href="{{ route('psicoprofe.index') }}" 
                           class="w-full lg:w-auto px-4 py-2 bg-gray-500 dark:bg-gray-700 text-white rounded-lg 
                                  hover:bg-gray-600 dark:hover:bg-gray-600 transition-colors duration-300 
                                  flex items-center justify-center">
                            <i class="fas fa-arrow-left mr-2"></i>Volver
                        </a>   
                    </div>
                </div>

                <!-- Información del Profesor -->
                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 mb-6 transition-colors duration-300">
                    <h3 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-100 transition-colors duration-300">Información Personal</h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-40 transition-colors duration-300">Nombre:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 transition-colors duration-300">{{ $profesor->nombre }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-40 transition-colors duration-300">Apellido Paterno:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 transition-colors duration-300">{{ $profesor->apellido_paterno }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-40 transition-colors duration-300">Apellido Materno:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 transition-colors duration-300">{{ $profesor->apellido_materno }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-40 transition-colors duration-300">Correo:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 break-all transition-colors duration-300">{{ $profesor->correo }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-40 transition-colors duration-300">N° Empleado:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 font-mono transition-colors duration-300">{{ $profesor->numero_empleado }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-40 transition-colors duration-300">Estado:</dt>
                            <dd class="mt-1 sm:mt-0">
                                <span class="px-2 py-1 rounded-full text-xs font-medium transition-colors duration-300
                                    {{ $profesor->estado == 'activo' 
                                        ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' 
                                        : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' }}">
                                    {{ $profesor->estado }}
                                </span>
                            </dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-40 transition-colors duration-300">Fecha Nac.:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 transition-colors duration-300">{{ optional($profesor->fecha_nacimiento)->format('d/m/Y') }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-start">
                            <dt class="font-semibold text-gray-700 dark:text-gray-300 text-sm sm:w-40 transition-colors duration-300">Descripción:</dt>
                            <dd class="text-gray-900 dark:text-gray-100 mt-1 sm:mt-0 transition-colors duration-300">{{ $profesor->descripcion ?? 'Sin descripción' }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- SECCIÓN: Observaciones -->
                <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-6 transition-colors duration-300">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 transition-colors duration-300">
                            Observaciones 
                            @if(auth()->user()->rol_id == 3)
                                <span class="text-sm font-normal text-gray-600 dark:text-gray-400 transition-colors duration-300">
                                    (Todas las observaciones)
                                </span>
                            @else
                                <span class="text-sm font-normal text-gray-600 dark:text-gray-400 transition-colors duration-300">
                                    (Solo mis observaciones)
                                </span>
                            @endif
                        </h3>
                        
                        <!-- Filtros de ordenación -->
                        <div class="flex flex-wrap gap-2">
                            <form id="filtroObservacionesProfesor" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="profesor_id" value="{{ $profesor->id }}">
                                
                                <label class="text-sm text-gray-600 dark:text-gray-400 transition-colors duration-300">Ordenar por:</label>
                                <select name="orden" 
                                        onchange="document.getElementById('filtroObservacionesProfesor').submit()"
                                        class="px-3 py-1.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg 
                                               bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 
                                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                                               transition-colors duration-300">
                                    <option value="recientes" {{ request('orden', 'recientes') == 'recientes' ? 'selected' : '' }}>
                                        Más recientes
                                    </option>
                                    <option value="antiguas" {{ request('orden') == 'antiguas' ? 'selected' : '' }}>
                                        Más antiguas
                                    </option>
                                    <option value="usuario" {{ request('orden') == 'usuario' ? 'selected' : '' }}>
                                        Por usuario
                                    </option>
                                </select>
                                
                                <!-- Botón para limpiar filtros -->
                                @if(request()->has('orden'))
                                    <a href="{{ route('psicoprofe.show', $profesor->id) }}" 
                                       class="px-3 py-1.5 text-sm bg-gray-200 dark:bg-gray-700 
                                              text-gray-700 dark:text-gray-300 rounded-lg 
                                              hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors duration-300">
                                        Limpiar
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <!-- Botón para agregar observación -->
                    @if(in_array(auth()->user()->rol_id, [1, 2, 3]))
                        <button type="button"
                                onclick="showObservacionForm()"
                                class="w-full sm:w-auto mb-4 px-4 py-2 bg-blue-600 dark:bg-blue-700 text-white rounded-lg 
                                       hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors duration-300 
                                       flex items-center justify-center">
                            <i class="fas fa-plus mr-2"></i>Agregar Observación
                        </button>

                        <!-- Formulario de Observaciones -->
                        <form id="formObservacionProfesor"
                              action="{{ route('observaciones-profesor.store', $profesor) }}"
                              method="POST"
                              class="hidden mb-6 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg 
                                     border border-gray-200 dark:border-gray-600 transition-colors duration-300">
                            @csrf
                            <div class="space-y-3">
                                <div>
                                    <textarea name="contenido"
                                            id="contenidoObservacionProfesor"
                                            rows="3"
                                            placeholder="Escribe una observación sobre el profesor (mínimo 5 palabras, máximo 200 caracteres)..."
                                            class="w-full p-3 border border-gray-300 dark:border-gray-600 
                                                   rounded-lg bg-white dark:bg-gray-700 
                                                   text-gray-900 dark:text-gray-100 
                                                   focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                                                   transition-colors duration-300 resize-vertical
                                                   @error('contenido') border-red-500 dark:border-red-500 @enderror"
                                            maxlength="200"
                                            required>{{ old('contenido') }}</textarea>
                                    
                                    <!-- Contadores -->
                                    <div class="flex justify-between items-center mt-1">
                                        <div class="text-xs">
                                            <span id="wordCountProfesor" class="font-medium">0</span> palabras | 
                                            <span id="charCountProfesor" class="font-medium">0</span>/200 caracteres
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            Mínimo: 5 palabras
                                        </div>
                                    </div>
                                    
                                    <!-- Mensajes de error -->
                                    <div id="wordErrorProfesor" class="text-xs text-red-500 dark:text-red-400 mt-1 hidden">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        <span id="wordErrorMessageProfesor"></span>
                                    </div>
                                    
                                    <div id="charErrorProfesor" class="text-xs text-red-500 dark:text-red-400 mt-1 hidden">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        <span id="charErrorMessageProfesor"></span>
                                    </div>
                                    
                                    @error('contenido')
                                        <div class="text-xs text-red-500 dark:text-red-400 mt-1">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="flex flex-col sm:flex-row gap-2">
                                    <button type="submit"
                                            id="submitObservacionProfesor"
                                            class="px-4 py-2 bg-green-600 dark:bg-green-700 text-white rounded-lg 
                                                   hover:bg-green-700 dark:hover:bg-green-600 
                                                   transition-colors duration-300 flex items-center justify-center 
                                                   order-2 sm:order-1 disabled:opacity-50 disabled:cursor-not-allowed"
                                            disabled>
                                        <i class="fas fa-save mr-2"></i>Guardar Observación
                                    </button>

                                    <button type="button"
                                            onclick="hideObservacionForm()"
                                            class="px-4 py-2 bg-gray-500 dark:bg-gray-600 text-white rounded-lg 
                                                   hover:bg-gray-600 dark:hover:bg-gray-500 
                                                   transition-colors duration-300 order-1 sm:order-2">
                                        Cancelar
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif

                    <!-- Listado de Observaciones -->
                    <div class="mt-4 space-y-3">
                        @php
                            // Obtener observaciones con filtros aplicados
                            $orden = request('orden', 'recientes');
                            $observaciones = $profesor->observacionesVisibles($orden)->get();
                        @endphp
                        
                        <!-- Contador de observaciones -->
                        <div class="mb-3 text-sm text-gray-600 dark:text-gray-400 transition-colors duration-300">
                            <i class="fas fa-comment mr-1"></i>
                            Mostrando {{ $observaciones->count() }} observación(es)
                        </div>
                        
                        @forelse ($observaciones as $obs)
                            <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg 
                                       border border-gray-200 dark:border-gray-600 
                                       transition-colors duration-300 hover:border-blue-300 dark:hover:border-blue-500">
                                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3">
                                    <div class="flex-1">
                                        <p class="text-gray-800 dark:text-gray-200 text-sm sm:text-base transition-colors duration-300">
                                            {{ $obs->contenido }}
                                        </p>
                                        <div class="flex flex-wrap items-center gap-2 mt-2">
                                            <!-- Fecha -->
                                            <small class="inline-flex items-center px-2 py-1 
                                                     bg-gray-100 dark:bg-gray-800 rounded text-xs 
                                                     text-gray-600 dark:text-gray-400 transition-colors duration-300">
                                                <i class="fas fa-calendar-alt mr-1"></i>
                                                {{ $obs->created_at->format('d/m/Y H:i') }}
                                            </small>
                                            
                                            <!-- Usuario -->
                                            @if($obs->usuario)
                                                <small class="inline-flex items-center px-2 py-1 
                                                         bg-blue-50 dark:bg-blue-900/30 rounded text-xs 
                                                         text-blue-600 dark:text-blue-300 transition-colors duration-300">
                                                    <i class="fas fa-user mr-1"></i>
                                                    {{ $obs->usuario->name }}
                                                </small>
                                            @endif
                                            
                                            <!-- Indicador de observación propia -->
                                            @if(auth()->id() == $obs->user_id)
                                                <small class="inline-flex items-center px-2 py-1 
                                                         bg-green-50 dark:bg-green-900/30 rounded text-xs 
                                                         text-green-600 dark:text-green-300 transition-colors duration-300">
                                                    <i class="fas fa-edit mr-1"></i>Mi observación
                                                </small>
                                            @endif
                                            
                                            <!-- Badge para orden actual -->
                                            @if($orden == 'recientes' && $loop->first)
                                                <small class="inline-flex items-center px-2 py-1 
                                                         bg-purple-50 dark:bg-purple-900/30 rounded text-xs 
                                                         text-purple-600 dark:text-purple-300 transition-colors duration-300">
                                                    <i class="fas fa-clock mr-1"></i>Más reciente
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Botón eliminar -->
                                    @if(auth()->id() == $obs->user_id || auth()->user()->rol_id == 3)
                                        <form action="{{ route('observaciones-profesor.destroy', $obs) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Eliminar esta observación?')"
                                              class="sm:w-auto w-full">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="w-full sm:w-auto px-3 py-2 bg-red-600 dark:bg-red-700 
                                                           text-white rounded text-sm hover:bg-red-700 dark:hover:bg-red-600 
                                                           transition-colors duration-300 flex items-center justify-center">
                                                <i class="fas fa-trash mr-1"></i>Eliminar
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500 dark:text-gray-400 
                                       bg-gray-50 dark:bg-gray-700/50 rounded-lg 
                                       border border-gray-200 dark:border-gray-600 transition-colors duration-300">
                                <i class="fas fa-comment-slash text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                                <p class="text-sm mb-2">
                                    @if(in_array(auth()->user()->rol_id, [1, 2]))
                                        No has registrado observaciones para este profesor
                                    @else
                                        No hay observaciones registradas
                                    @endif
                                </p>
                                @if(request()->has('orden'))
                                    <a href="{{ route('psicoprofe.show', $profesor->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 mt-2 text-sm 
                                              bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 
                                              rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 
                                              transition-colors duration-300">
                                        <i class="fas fa-times mr-1"></i>Limpiar filtros
                                    </a>
                                @endif
                            </div>
                        @endforelse
                    </div>
                </div>
                
                <!-- SECCIÓN: Tests del Profesor -->
                <div class="mb-6 mt-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 transition-colors duration-300">
                        Tests Asignados al Profesor
                    </h3>

                    @if($profesor->tests && $profesor->tests->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($profesor->tests as $test)
                                @php
                                    if ($test->test_numero === 'test_tmms24') {
                                        $bg = 'bg-blue-50 dark:bg-blue-900/20';
                                        $border = 'border-blue-200 dark:border-blue-800';
                                        $btn = 'bg-blue-600 dark:bg-blue-700 hover:bg-blue-700 dark:hover:bg-blue-600';
                                        $nombre = 'Estados Emocionales';
                                    } elseif ($test->test_numero === 'test_bigfive') {
                                        $bg = 'bg-green-50 dark:bg-green-900/20';
                                        $border = 'border-green-200 dark:border-green-800';
                                        $btn = 'bg-green-600 dark:bg-green-700 hover:bg-green-700 dark:hover:bg-green-600';
                                        $nombre = 'Personalidad (Big Five)';
                                    } elseif ($test->test_numero === 'test_terman') {
                                        $bg = 'bg-purple-50 dark:bg-purple-900/20';
                                        $border = 'border-purple-200 dark:border-purple-800';
                                        $btn = 'bg-purple-600 dark:bg-purple-700 hover:bg-purple-700 dark:hover:bg-purple-600';
                                        $nombre = 'Terman–Merrill';
                                    } else {
                                        $bg = 'bg-gray-50 dark:bg-gray-900/20';
                                        $border = 'border-gray-200 dark:border-gray-700';
                                        $btn = 'bg-gray-600 dark:bg-gray-700 hover:bg-gray-700 dark:hover:bg-gray-600';
                                        $nombre = strtoupper(str_replace('test_', '', $test->test_numero));
                                    }
                                @endphp

                                <div class="p-4 rounded-lg border {{ $border }} {{ $bg }} 
                                         shadow-sm hover:shadow-md transition-all duration-300">
                                    <!-- Header -->
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-semibold text-gray-800 dark:text-gray-200 text-sm transition-colors duration-300">
                                            {{ $nombre }}
                                        </h4>
                                        <span class="text-xs px-2 py-1 rounded-full bg-white dark:bg-gray-800 
                                                   border border-gray-300 dark:border-gray-600 
                                                   text-gray-600 dark:text-gray-300 transition-colors duration-300">
                                            {{ strtoupper(str_replace('test_', '', $test->test_numero)) }}
                                        </span>
                                    </div>

                                    <!-- Descripción -->
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mb-4 transition-colors duration-300">
                                        Evaluación psicológica aplicada al profesor.
                                    </p>

                                    <!-- Estado del test -->
                                    @php
                                        $intento = match($test->test_numero) {
                                            'test_tmms24' => \App\Models\Tmms24TestProfesor::where('test_asignado_id', $test->id)->first(),
                                            'test_terman' => \App\Models\TermanTestProfesor::where('test_asignado_id', $test->id)->first(),
                                            'test_bigfive' => \App\Models\BigFiveTestProfesor::where('test_asignado_id', $test->id)->first(),
                                            default => null
                                        };
                                    @endphp
                                    
                                    <div class="mb-3">
                                        @if($intento && $intento->finished_at)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs 
                                                      font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 
                                                      transition-colors duration-300">
                                                <i class="fas fa-check-circle mr-1"></i> Completado
                                            </span>
                                        @elseif($intento && $intento->started_at)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs 
                                                      font-medium bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 
                                                      transition-colors duration-300">
                                                <i class="fas fa-spinner mr-1"></i> En progreso
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs 
                                                      font-medium bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 
                                                      transition-colors duration-300">
                                                <i class="fas fa-clock mr-1"></i> Pendiente
                                            </span>
                                        @endif
                                        
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 transition-colors duration-300">
                                            Asignado: {{ \Carbon\Carbon::parse($test->fecha_asignacion)->format('d/m/Y') }}
                                        </p>
                                    </div>

                                    <!-- Acciones -->
                                    <div class="flex space-x-2">                                                                             
                                        @if($intento && $intento->finished_at)
                                            <a href="{{ route('psicoprofe.resultados', [$profesor->id, $test->id]) }}"
                                               class="flex-1 flex items-center justify-center px-3 py-2 text-sm 
                                                      bg-indigo-600 dark:bg-indigo-700 text-white rounded-lg 
                                                      hover:bg-indigo-700 dark:hover:bg-indigo-600 transition-colors duration-300">
                                                <i class="fas fa-chart-bar mr-2"></i>Resultados
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 text-gray-500 dark:text-gray-400 
                                  bg-gray-50 dark:bg-gray-900/50 rounded-lg 
                                  border border-gray-200 dark:border-gray-700 transition-colors duration-300">
                            <i class="fas fa-clipboard-list text-3xl mb-2 text-gray-300 dark:text-gray-600"></i>
                            <p class="text-sm">Este profesor no tiene tests asignados.</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</x-app-layout>

<!-- Agregar Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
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
        
        // Inicializar validación del formulario de observaciones para profesor
        initObservacionProfesorValidation();
    });
    
    // Función para mostrar el formulario de observaciones
    function showObservacionForm() {
        const form = document.getElementById('formObservacionProfesor');
        const textarea = document.getElementById('contenidoObservacionProfesor');
        
        form.classList.remove('hidden');
        form.classList.add('block');
        
        // Enfocar el textarea después de un breve retraso
        setTimeout(() => {
            if (textarea) {
                textarea.focus();
                textarea.dispatchEvent(new Event('input'));
            }
        }, 100);
        
        // Desplazar suavemente al formulario
        form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    
    // Función para ocultar el formulario de observaciones
    function hideObservacionForm() {
        const form = document.getElementById('formObservacionProfesor');
        const textarea = document.getElementById('contenidoObservacionProfesor');
        
        form.classList.add('hidden');
        form.classList.remove('block');
        
        // Limpiar el textarea
        if (textarea) {
            textarea.value = '';
            textarea.dispatchEvent(new Event('input'));
        }
    }
    
    // Inicializar validación del formulario de observaciones para profesor
    function initObservacionProfesorValidation() {
        const textarea = document.getElementById('contenidoObservacionProfesor');
        const wordCountElement = document.getElementById('wordCountProfesor');
        const charCountElement = document.getElementById('charCountProfesor');
        const wordErrorElement = document.getElementById('wordErrorProfesor');
        const wordErrorMessage = document.getElementById('wordErrorMessageProfesor');
        const charErrorElement = document.getElementById('charErrorProfesor');
        const charErrorMessage = document.getElementById('charErrorMessageProfesor');
        const submitButton = document.getElementById('submitObservacionProfesor');
        
        if (!textarea) return;
        
        // Función para contar palabras
        function countWords(text) {
            if (!text.trim()) return 0;
            
            // Eliminar espacios extra y dividir por espacios
            const cleanText = text.trim()
                .replace(/\s+/g, ' ') // Reemplazar múltiples espacios por uno
                .replace(/^\s+|\s+$/g, ''); // Eliminar espacios al inicio y final
            
            if (!cleanText) return 0;
            
            return cleanText.split(' ').filter(word => word.length > 0).length;
        }
        
        // Función para validar el texto
        function validateText() {
            const text = textarea.value;
            const charCount = text.length;
            
            // Actualizar contador de caracteres
            charCountElement.textContent = charCount;
            charCountElement.className = 'font-medium';
            
            // Contar palabras
            const wordCount = countWords(text);
            wordCountElement.textContent = wordCount;
            wordCountElement.className = 'font-medium';
            
            // Validar caracteres
            let isValidChars = true;
            if (charCount > 200) {
                charErrorElement.classList.remove('hidden');
                charErrorMessage.textContent = `Máximo 200 caracteres. Tienes ${charCount}.`;
                charCountElement.classList.add('text-red-500', 'dark:text-red-400');
                isValidChars = false;
            } else {
                charErrorElement.classList.add('hidden');
                if (charCount > 180) {
                    charCountElement.classList.add('text-yellow-500', 'dark:text-yellow-400');
                } else if (charCount > 0) {
                    charCountElement.classList.add('text-green-600', 'dark:text-green-400');
                }
            }
            
            // Validar palabras
            let isValidWords = true;
            if (text.trim().length > 0) {
                if (wordCount < 5) {
                    wordErrorElement.classList.remove('hidden');
                    wordErrorMessage.textContent = `Mínimo 5 palabras. Tienes ${wordCount}.`;
                    wordCountElement.classList.add('text-red-500', 'dark:text-red-400');
                    isValidWords = false;
                } else {
                    wordErrorElement.classList.add('hidden');
                    wordCountElement.classList.add('text-green-600', 'dark:text-green-400');
                }
            } else {
                wordErrorElement.classList.add('hidden');
                isValidWords = false;
            }
            
            // Actualizar borde del textarea
            if (!isValidChars || !isValidWords) {
                textarea.classList.remove('border-green-500', 'dark:border-green-500');
                textarea.classList.add('border-red-500', 'dark:border-red-500');
            } else if (charCount > 0) {
                textarea.classList.remove('border-red-500', 'dark:border-red-500');
                textarea.classList.add('border-green-500', 'dark:border-green-500');
            } else {
                textarea.classList.remove('border-red-500', 'dark:border-red-500', 'border-green-500', 'dark:border-green-500');
                textarea.classList.add('border-gray-300', 'dark:border-gray-600');
            }
            
            // Habilitar/deshabilitar botón
            if (submitButton) {
                submitButton.disabled = !(isValidChars && isValidWords && text.trim().length > 0);
            }
            
            return { isValidChars, isValidWords, charCount, wordCount };
        }
        
        // Validar al escribir
        textarea.addEventListener('input', validateText);
        
        // Prevenir escribir más de 200 caracteres
        textarea.addEventListener('keydown', function(e) {
            if (this.value.length >= 200 && 
                e.key.length === 1 && 
                !e.ctrlKey && !e.metaKey && 
                e.key !== 'Backspace' && e.key !== 'Delete') {
                e.preventDefault();
                
                // Mostrar alerta visual
                charErrorElement.classList.remove('hidden');
                charErrorMessage.textContent = `Límite de 200 caracteres alcanzado.`;
                
                // Animación de alerta
                textarea.classList.add('animate-pulse');
                setTimeout(() => textarea.classList.remove('animate-pulse'), 500);
            }
        });
        
        // Validar al cargar si hay contenido previo (por errores del servidor)
        if (textarea.value.trim()) {
            setTimeout(() => validateText(), 100);
        }
        
        // Validar antes de enviar el formulario
        const formObservacionProfesor = document.getElementById('formObservacionProfesor');
        if (formObservacionProfesor && submitButton) {
            formObservacionProfesor.addEventListener('submit', function(e) {
                const validation = validateText();
                
                if (!validation.isValidChars || !validation.isValidWords) {
                    e.preventDefault();
                    
                    // Mostrar mensajes de error
                    if (!validation.isValidChars) {
                        charErrorElement.classList.remove('hidden');
                        charErrorElement.classList.add('animate-pulse');
                    }
                    if (!validation.isValidWords) {
                        wordErrorElement.classList.remove('hidden');
                        wordErrorElement.classList.add('animate-pulse');
                    }
                    
                    // Enfocar el textarea
                    textarea.focus();
                    
                    // Quitar animaciones después de 1 segundo
                    setTimeout(() => {
                        charErrorElement.classList.remove('animate-pulse');
                        wordErrorElement.classList.remove('animate-pulse');
                    }, 1000);
                    
                    return false;
                }
                
                // Mostrar indicador de carga
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Guardando...';
                
                return true;
            });
        }
    }
</script>

<style>
    :root {
        color-scheme: light dark;
    }
    
    * {
        transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
    }
    
    select option {
        background-color: white;
        color: black;
    }
    
    .dark select option {
        background-color: #374151;
        color: #f9fafb;
    }
    
    /* Animaciones para validación */
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    
    .animate-pulse {
        animation: pulse 0.5s ease-in-out 2;
    }
    
    /* Colores para validación */
    #charCountProfesor.text-green-600 { color: #059669; }
    .dark #charCountProfesor.dark\:text-green-400 { color: #34d399; }
    
    #charCountProfesor.text-red-500 { color: #ef4444; }
    .dark #charCountProfesor.dark\:text-red-400 { color: #f87171; }
    
    #charCountProfesor.text-yellow-500 { color: #f59e0b; }
    .dark #charCountProfesor.dark\:text-yellow-400 { color: #fbbf24; }
    
    #wordCountProfesor.text-green-600 { color: #059669; }
    .dark #wordCountProfesor.dark\:text-green-400 { color: #34d399; }
    
    #wordCountProfesor.text-red-500 { color: #ef4444; }
    .dark #wordCountProfesor.dark\:text-red-400 { color: #f87171; }
    
    /* Estados del textarea */
    textarea.border-green-500 { border-color: #10b981 !important; }
    .dark textarea.dark\:border-green-500 { border-color: #047857 !important; }
    
    textarea.border-red-500 { border-color: #ef4444 !important; }
    .dark textarea.dark\:border-red-500 { border-color: #f87171 !important; }
    
    /* Botón deshabilitado */
    button:disabled {
        opacity: 0.5;
        cursor: not-allowed !important;
    }
    
    /* Transición para mostrar/ocultar formulario */
    #formObservacionProfesor {
        transition: all 0.3s ease;
    }
    
    /* Mejoras para el botón de guardar cuando está deshabilitado */
    #submitObservacionProfesor:disabled:hover {
        background-color: #059669 !important;
    }
    
    .dark #submitObservacionProfesor:disabled:hover {
        background-color: #047857 !important;
    }
    
    /* Mejoras de accesibilidad para focos */
    button:focus, a:focus, input:focus, textarea:focus {
        outline: 2px solid #3b82f6;
        outline-offset: 2px;
    }
    
    .dark button:focus, .dark a:focus, .dark input:focus, .dark textarea:focus {
        outline-color: #60a5fa;
    }
</style>