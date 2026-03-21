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
                        Informe de Resultados – BIG FIVE (Profesor)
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
                        <div><strong>Nombre:</strong> {{ $profesor->nombre }} {{ $profesor->apellido_materno }} {{ $profesor->apellido_paterno }}</div>
                         <div><strong>N° Empleado:</strong> {{ $profesor->numero_empleado }}</div>
                        <div><strong>Fecha:</strong> {{ $intento->finished_at ? \Carbon\Carbon::parse($intento->finished_at)->format('d/m/Y H:i') : 'No finalizado' }}</div>
                        
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm mt-3">
                        
                        <div><strong>Departamento:</strong> {{ $profesor->departamento ?? 'No asignado' }}</div>
                    </div>
                </div>

                <!-- Puntaje -->
                <div class="bg-blue-100 border border-blue-300 text-blue-900
                            dark:bg-blue-900/30 dark:border-blue-700 dark:text-blue-200
                            rounded-lg p-4 mb-6">
                    <h3 class="text-lg font-semibold">
                        Resultados Generales
                    </h3>
                    <p class="mt-2">
                        Puntaje total: <strong>{{ $puntajeTotal }}</strong>
                    </p>
                </div>

                <!-- Resultados por factor -->
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">
                    Resultados por factor
                </h3>

                <div class="overflow-x-auto mb-6">
                    <table class="w-full text-sm border border-gray-300 dark:border-gray-600">
                        <thead class="bg-gray-200 text-gray-900
                                     dark:bg-gray-700 dark:text-gray-100">
                            <tr>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Factor</th>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Puntaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resultados as $factor => $valor)
                                <tr class="hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                    <td class="border px-3 py-2 font-semibold
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $factor }}
                                    </td>
                                    <td class="border px-3 py-2 text-center
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $valor }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Gráfica -->
                <div class="bg-gray-100 border border-gray-300
                            dark:bg-gray-700/60 dark:border-gray-600
                            p-4 rounded-lg mb-6">
                    <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-gray-100">
                        Gráfica de resultados
                    </h3>
                    <canvas id="bigfiveChart" height="120"></canvas>
                </div>

                <!-- Respuestas -->
                <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-gray-100">
                    Respuestas del profesor
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm border border-gray-300 dark:border-gray-600">
                        <thead class="bg-gray-200 text-gray-900
                                     dark:bg-gray-700 dark:text-gray-100">
                            <tr>
                                <th class="border px-2 py-2 border-gray-300 dark:border-gray-600">#</th>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Pregunta</th>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Respuesta</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($detallePreguntas as $pregunta)
                                <tr class="hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                    <td class="border px-2 py-1 text-center
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $pregunta['numero'] }}
                                    </td>
                                    <td class="border px-3 py-1
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $pregunta['texto'] }}
                                    </td>
                                    <td class="border px-3 py-1 text-center
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $pregunta['respuesta'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Botón PDF -->
                <div class="mt-6 text-right">
                    <a href="{{ route('bigfive.profesor.pdf', [$profesor->id, $intento->id]) }}"
                       class="inline-flex items-center space-x-2
                              bg-red-600 hover:bg-red-700 text-white
                              px-4 py-2 rounded-lg transition">
                        <i class="fas fa-file-pdf"></i>
                        <span>Generar PDF</span>
                    </a>
                </div>

            </div>
        </main>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('bigfiveChart');

        const labels = @json(array_keys($resultados));
        const dataValues = @json(array_values($resultados));

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Puntaje por factor',
                    data: dataValues,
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
                        max: 30,
                        ticks: { color: '#e5e7eb' },
                        grid: { color: '#374151' }
                    }
                }
            }
        });
    </script>
</x-app-layout>