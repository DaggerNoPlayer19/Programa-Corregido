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

                <!-- Encabezado -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-gray-100 transition-colors duration-300">
                        Historial — {{ strtoupper(str_replace('test_', '', $asignacion->test_numero)) }}
                    </h2>
                    <a href="#" 
                    onclick="history.back(); return false;" 
                    class="px-4 py-2 bg-gray-600 dark:bg-gray-700 text-white rounded-lg hover:bg-gray-700 dark:hover:bg-gray-600 transition-colors duration-300 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Volver
                    </a>
                </div>

                <!-- Información del Profesor -->
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6 transition-colors duration-300">
                    <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-3 transition-colors duration-300">
                        Información del Profesor
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div class="flex items-center">
                            <i class="fas fa-user mr-2 text-blue-600 dark:text-blue-400"></i>
                            <span class="text-blue-800 dark:text-blue-300">
                                <strong class="text-blue-900 dark:text-blue-200">Nombre:</strong> 
                                {{ $profesor->nombre }} {{ $profesor->apellido_paterno }} {{ $profesor->apellido_materno }}
                            </span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-id-card mr-2 text-blue-600 dark:text-blue-400"></i>
                            <span class="text-blue-800 dark:text-blue-300">
                                <strong class="text-blue-900 dark:text-blue-200">N° Empleado:</strong> {{ $profesor->numero_empleado }}
                            </span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-envelope mr-2 text-blue-600 dark:text-blue-400"></i>
                            <span class="text-blue-800 dark:text-blue-300">
                                <strong class="text-blue-900 dark:text-blue-200">Correo:</strong> {{ $profesor->correo }}
                            </span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-building mr-2 text-blue-600 dark:text-blue-400"></i>
                            <span class="text-blue-800 dark:text-blue-300">
                                <strong class="text-blue-900 dark:text-blue-200">Departamento:</strong> {{ $profesor->departamento ?? 'No asignado' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Historial de Intentos -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 transition-colors duration-300">
                        Intentos Registrados
                    </h3>

                    <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                        <table class="w-full text-sm text-gray-700 dark:text-gray-200">
                            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 uppercase">
                                <tr>
                                    <th class="p-3 text-left">#</th>
                                    <th class="p-3 text-left">Fecha</th>
                                    <th class="p-3 text-left">Estado</th>
                                    <th class="p-3 text-left">Duración</th>
                                    <th class="p-3 text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($intentos as $index => $intento)
                                    <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-900 transition-colors">
                                        <td class="p-3 font-semibold">Intento #{{ $index + 1 }}</td>
                                        <td class="p-3">
                                            @if($intento->finished_at)
                                                {{ \Carbon\Carbon::parse($intento->finished_at)->format('d/m/Y H:i') }}
                                            @elseif($intento->started_at)
                                                {{ \Carbon\Carbon::parse($intento->started_at)->format('d/m/Y H:i') }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="p-3">
                                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                                {{ $intento->finished_at 
                                                    ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300' 
                                                    : ($intento->started_at
                                                        ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300'
                                                        : 'bg-gray-100 dark:bg-gray-900/30 text-gray-700 dark:text-gray-300') }}">
                                                {{ $intento->finished_at ? 'Finalizado' : ($intento->started_at ? 'En proceso' : 'Pendiente') }}
                                            </span>
                                        </td>
                                        <td class="p-3">
                                            @if($intento->started_at && $intento->finished_at)
                                                @php
                                                    $start = \Carbon\Carbon::parse($intento->started_at);
                                                    $end = \Carbon\Carbon::parse($intento->finished_at);
                                                    $duration = $start->diff($end);
                                                @endphp
                                                {{ $duration->format('%H:%I:%S') }}
                                            @elseif($intento->started_at)
                                                <span class="text-yellow-600 dark:text-yellow-400">En curso</span>
                                            @else
                                                <span class="text-gray-400 dark:text-gray-500">—</span>
                                            @endif
                                        </td>
                                        <td class="p-3 text-center">
                                            @php
                                                $boton = match($asignacion->test_numero) {
                                                    'test_bigfive' => ['ruta' => 'psicoprofe.bigfive.informe', 'color' => 'bg-green-600 hover:bg-green-700'],
                                                    'test_terman' => ['ruta' => 'psicoprofe.terman.informe', 'color' => 'bg-purple-600 hover:bg-purple-700'],
                                                    'test_tmms24' => ['ruta' => 'psicoprofe.tmms24.informe', 'color' => 'bg-blue-600 hover:bg-blue-700'],
                                                    default => null
                                                };
                                            @endphp

                                            @if ($intento->finished_at && $boton)
                                                <a href="{{ route($boton['ruta'], [$profesor->id, $intento->id]) }}"
                                                   class="px-4 py-2 text-white font-semibold rounded-lg shadow-sm transition transform hover:scale-105 inline-flex items-center gap-2 {{ $boton['color'] }}">
                                                    <i class="fa-solid fa-file-alt"></i> Ver Informe
                                                </a>
                                            @elseif($intento->started_at && !$intento->finished_at)
                                                <span class="text-sm text-yellow-600 dark:text-yellow-400 italic">
                                                    <i class="fas fa-spinner fa-spin mr-1"></i> En curso
                                                </span>
                                            @else
                                                <span class="text-sm text-gray-400 dark:text-gray-500 italic">No disponible</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-4 text-center text-gray-500 dark:text-gray-400 text-lg">
                                            No hay intentos registrados para este test
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Estadísticas rápidas -->
                @if($intentos->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg mr-3">
                                <i class="fas fa-list-ol text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Total Intentos</p>
                                <p class="text-2xl font-bold text-gray-800 dark:text-gray-200">{{ $intentos->count() }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-100 dark:bg-green-900/30 rounded-lg mr-3">
                                <i class="fas fa-check-circle text-green-600 dark:text-green-400"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Completados</p>
                                <p class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                                    {{ $intentos->where('finished_at', '!=', null)->count() }}
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center">
                            <div class="p-2 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg mr-3">
                                <i class="fas fa-clock text-yellow-600 dark:text-yellow-400"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">En Proceso</p>
                                <p class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                                    {{ $intentos->where('finished_at', null)->where('started_at', '!=', null)->count() }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Nota / Instrucciones -->
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 transition-colors duration-300">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-yellow-500 dark:text-yellow-400 mt-1 mr-3"></i>
                        <div>
                            <h4 class="font-semibold text-yellow-800 dark:text-yellow-300 text-sm">Nota</h4>
                            <p class="text-yellow-700 dark:text-yellow-400 text-xs mt-1">
                                • Los intentos finalizados muestran el botón de informe.<br>
                                • Si el intento está en proceso, el informe no estará disponible.<br>
                                • Solo se pueden ver informes de intentos completados.<br>
                                • La duración se calcula desde el inicio hasta la finalización del test.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</x-app-layout>