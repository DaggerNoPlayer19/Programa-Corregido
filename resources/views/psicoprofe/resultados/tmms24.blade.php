<x-app-layout>
    @php
        $hideSidebar = Route::is('profile.edit') || Route::is('user.edit') || Route::is('profile.update');
    @endphp

    <div class="flex">
        @unless($hideSidebar)
            <x-sidebar />
        @endunless

        <main class="ml-0 lg:ml-64 flex-1 p-3 sm:p-4 md:p-6 bg-gray-100 dark:bg-gray-900 transition-colors duration-300">
            <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg shadow-md dark:shadow-gray-700/30 transition-colors duration-300">

                <!-- Encabezado -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-gray-100">
                        Informe de Resultados – {{ $nombreTest }}
                    </h2>
                    <a href="#" 
                    onclick="history.back(); return false;" 
                    class="px-4 py-2 bg-gray-600 dark:bg-gray-700 text-white rounded-lg hover:bg-gray-700 dark:hover:bg-gray-600 transition-colors duration-300 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Volver
                    </a>
                </div>

                <!-- Información del profesor -->
                <div class="bg-green-100 border border-green-300 text-green-900
                            dark:bg-green-900/30 dark:border-green-700 dark:text-green-200
                            rounded-lg p-4 mb-6">
                    <h3 class="text-lg font-semibold mb-3">
                        Información del Profesor
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div><strong>Nombre:</strong> {{ $profesor->nombre }} {{ $profesor->apellido_paterno }} {{ $profesor->apellido_materno }}</div>
                        <div><strong>N° Empleado:</strong> {{ $profesor->numero_empleado }}</div>
                        <div><strong>Fecha:</strong> {{ $intento->finished_at ? \Carbon\Carbon::parse($intento->finished_at)->format('d/m/Y H:i') : 'No finalizado' }}</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm mt-3">
                        
                        <div><strong>Departamento:</strong> {{ $profesor->departamento ?? 'No asignado' }}</div>
                    </div>
                    
                    @if(isset($profesor->sexo))
                    <div class="mt-3 text-sm">
                        <strong>Sexo registrado:</strong> {{ ucfirst($profesor->sexo) }}
                    </div>
                    @endif
                </div>

                <!-- NUEVO: Botón para cambiar género -->
                <div class="bg-purple-100 border border-purple-300 text-purple-900
                            dark:bg-purple-900/30 dark:border-purple-700 dark:text-purple-200
                            rounded-lg p-4 mb-6">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div>
                            <span class="text-sm font-medium">Interpretación basada en:</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold ml-2
                                {{ $generoVisualizacion == 'hombre' ? 'bg-blue-500 text-white' : 'bg-pink-500 text-white' }}">
                                <i class="fas {{ $generoVisualizacion == 'hombre' ? 'fa-mars' : 'fa-venus' }} mr-1"></i>
                                {{ ucfirst($generoVisualizacion) }}
                            </span>
                            
                            @if(isset($profesor->sexo) && $generoVisualizacion != $profesor->sexo)
                                <span class="text-xs text-gray-600 dark:text-gray-400 ml-2">
                                    (Profesor registrado como: {{ ucfirst($profesor->sexo) }})
                                </span>
                            @endif
                        </div>
                        
                        <form method="POST" action="{{ route('psicoprofe.tmms24.cambiar-genero', [$profesor, $intento]) }}" class="inline">
                            @csrf
                            <input type="hidden" name="genero" value="{{ $generoVisualizacion == 'hombre' ? 'mujer' : 'hombre' }}">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                <i class="fas fa-exchange-alt mr-2"></i>
                                Cambiar a {{ $generoVisualizacion == 'hombre' ? 'Mujer' : 'Hombre' }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Resultados -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                    <!-- Tabla -->
                    <div class="bg-blue-100 border border-blue-300 text-blue-900
                                dark:bg-blue-900/30 dark:border-blue-700 dark:text-blue-200
                                rounded-lg p-4">
                        <h3 class="text-lg font-semibold mb-4">
                            Resultados por Factor
                        </h3>

                        <table class="w-full text-sm border border-gray-300 dark:border-gray-600">
                            <thead class="bg-gray-200 text-gray-900
                                         dark:bg-gray-700 dark:text-gray-100">
                                <tr>
                                    <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Factor</th>
                                    <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Puntaje</th>
                                    <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Interpretación</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                    <td class="border px-3 py-2 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">Percepción</td>
                                    <td class="border px-3 py-2 text-center text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">{{ $percepcion }}</td>
                                    <td class="border px-3 py-2 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">{{ $interpretacion['percepcion'] }}</td>
                                </tr>
                                <tr class="hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                    <td class="border px-3 py-2 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">Comprensión</td>
                                    <td class="border px-3 py-2 text-center text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">{{ $comprension }}</td>
                                    <td class="border px-3 py-2 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">{{ $interpretacion['comprension'] }}</td>
                                </tr>
                                <tr class="hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                    <td class="border px-3 py-2 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">Regulación</td>
                                    <td class="border px-3 py-2 text-center text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">{{ $regulacion }}</td>
                                    <td class="border px-3 py-2 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">{{ $interpretacion['regulacion'] }}</td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <!-- NUEVO: Tabla de referencia rápida -->
                        <div class="mt-4 text-xs text-gray-600 dark:text-gray-400">
                            <details class="cursor-pointer">
                                <summary class="font-medium mb-2">Ver tabla de referencia</summary>
                                <div class="grid grid-cols-2 gap-2 mt-2">
                                    <div class="bg-white dark:bg-gray-800 p-2 rounded">
                                        <strong class="text-blue-700 dark:text-blue-300">Hombres:</strong>
                                        <ul class="list-disc list-inside mt-1">
                                            <li>Percepción: &lt;21 (bajo), 22-32 (adec), &gt;33 (alto)</li>
                                            <li>Comprensión: &lt;25 (bajo), 26-35 (adec), &gt;36 (excelente)</li>
                                            <li>Regulación: &lt;23 (bajo), 24-35 (adec), &gt;36 (excelente)</li>
                                        </ul>
                                    </div>
                                    <div class="bg-white dark:bg-gray-800 p-2 rounded">
                                        <strong class="text-pink-700 dark:text-pink-300">Mujeres:</strong>
                                        <ul class="list-disc list-inside mt-1">
                                            <li>Percepción: &lt;24 (bajo), 25-35 (adec), &gt;36 (alto)</li>
                                            <li>Comprensión: &lt;23 (bajo), 24-34 (adec), &gt;35 (excelente)</li>
                                            <li>Regulación: &lt;23 (bajo), 24-34 (adec), &gt;35 (excelente)</li>
                                        </ul>
                                    </div>
                                </div>
                            </details>
                        </div>
                    </div>

                    <!-- Gráfica -->
                    <div class="bg-gray-100 border border-gray-300
                                dark:bg-gray-700/60 dark:border-gray-600
                                rounded-lg p-4">
                        <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">
                            Gráfica de Resultados
                        </h3>
                        <canvas id="graficaTmms24"></canvas>
                    </div>

                </div>

                <!-- Preguntas -->
                <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-gray-100">
                    Preguntas y Respuestas
                </h3>

                <div class="overflow-x-auto mb-8">
                    <table class="w-full text-sm border border-gray-300 dark:border-gray-600">
                        <thead class="bg-gray-200 text-gray-900
                                     dark:bg-gray-700 dark:text-gray-100">
                            <tr>
                                <th class="border px-2 py-2 border-gray-300 dark:border-gray-600">#</th>
                                <th class="border px-2 py-2 border-gray-300 dark:border-gray-600">Pregunta</th>
                                <th class="border px-2 py-2 border-gray-300 dark:border-gray-600">Respuesta</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($preguntasConRespuestas as $p)
                                <tr class="hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                    <td class="border px-2 py-1 text-center text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">{{ $p['numero'] }}</td>
                                    <td class="border px-2 py-1 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">{{ $p['texto'] }}</td>
                                    <td class="border px-2 py-1 text-center text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">
                                        {{ $p['respuesta'] ?? 'Sin contestar' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Botones de acción -->
                    <div class="mt-6 text-right">
                    <a href="{{ route('tmms24.profesor.pdf', [$profesor->id, $intento->id]) }}?genero={{ $generoVisualizacion }}"
                       class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                        <i class="fas fa-file-pdf mr-2"></i>
                        Generar PDF ({{ ucfirst($generoVisualizacion) }})
                    </a>
                </div>

            </div>
        </main>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('graficaTmms24');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($grafica['labels']),
                datasets: [{
                    label: 'Puntaje',
                    data: @json($grafica['data']),
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: { color: '#e5e7eb' }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#e5e7eb' },
                        grid: { color: '#374151' }
                    },
                    y: {
                        beginAtZero: true,
                        max: 40,
                        ticks: { color: '#e5e7eb' },
                        grid: { color: '#374151' }
                    }
                }
            }
        });
    </script>
</x-app-layout>