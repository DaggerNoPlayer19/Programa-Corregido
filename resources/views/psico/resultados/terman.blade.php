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
                        Informe de Resultados – TERMAN
                    </h2>
                    <a href="#" 
                    onclick="history.back(); return false;" 
                    class="px-4 py-2 bg-gray-600 dark:bg-gray-700 text-white rounded-lg hover:bg-gray-700 dark:hover:bg-gray-600 transition-colors duration-300 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Volver
                    </a>
                </div>

                <!-- Información del alumno -->
                <div class="bg-green-100 border border-green-300 text-green-900
                            dark:bg-green-900/30 dark:border-green-700 dark:text-green-200
                            rounded-lg p-4 mb-6">
                    <h3 class="text-lg font-semibold mb-3">
                        Información del Alumno
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <strong>Nombre:</strong>
                            {{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}
                        </div>
                        <div>
                            <strong>Matrícula:</strong>
                            {{ $alumno->matricula }}
                        </div>
                        <div>
                            <strong>Fecha de aplicación:</strong> 
                            {{ $intento->finished_at ? $intento->finished_at->format('d/m/Y') : 'No finalizado' }}
                        </div>
                        
                        <div>
                            <strong>Correo:</strong> {{ $alumno->correo }}
                        </div>

                        @if(isset($alumno->fecha_nacimiento))
                        <div>
                            <strong>Edad:</strong> 
                            {{ \Carbon\Carbon::parse($alumno->fecha_nacimiento)->age }} años
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Resultados Generales con CI -->
                <div class="bg-blue-100 border border-blue-300 text-blue-900
                            dark:bg-blue-900/30 dark:border-blue-700 dark:text-blue-200
                            rounded-lg p-4 mb-6">
                    <h3 class="text-lg font-semibold mb-3">
                        Resultados Generales
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-white dark:bg-gray-800 p-3 rounded-lg text-center">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Puntaje Total</span>
                            <p class="text-2xl font-bold text-blue-700 dark:text-blue-300">{{ $puntajeTotal }}</p>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 p-3 rounded-lg text-center">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Edad Mental</span>
                            <p class="text-2xl font-bold text-green-700 dark:text-green-300">{{ $edadMental }} meses</p>
                            <p class="text-xs">{{ round($edadMental/12, 1) }} años</p>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 p-3 rounded-lg text-center">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Cociente Intelectual</span>
                            <p class="text-2xl font-bold text-purple-700 dark:text-purple-300">{{ $ci }}</p>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 p-3 rounded-lg text-center">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Diagnóstico</span>
                            <p class="text-md font-bold text-red-700 dark:text-red-300">{{ $diagnosticoCI }}</p>
                        </div>
                    </div>
                </div>

                <!-- Tabla de resultados por serie con más detalles -->
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">
                    Resultados por Serie
                </h3>

                <div class="overflow-x-auto mb-6">
                    <table class="w-full text-sm border border-gray-300 dark:border-gray-600">
                        <thead class="bg-gray-200 text-gray-900
                                     dark:bg-gray-700 dark:text-gray-100">
                            <tr>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Serie</th>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Puntaje</th>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Aciertos</th>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">% Eficiencia</th>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Rango</th>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Interpretación</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resultados as $serie => $data)
                                <tr class="hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                    <td class="border px-3 py-2 font-semibold
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $serie }}
                                    </td>
                                    <td class="border px-3 py-2 text-center
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $data['puntaje'] }}
                                    </td>
                                    <td class="border px-3 py-2 text-center
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $data['aciertos'] }}/{{ $data['total'] }}
                                    </td>
                                    <td class="border px-3 py-2 text-center
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $data['porcentaje_eficiencia'] }}%
                                    </td>
                                    <td class="border px-3 py-2 text-center
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        <span class="px-2 py-1 rounded-full text-xs
                                            @if(str_contains($data['rango'], 'MUY ALTO') || str_contains($data['rango'], 'ALTO'))
                                                bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                            @elseif(str_contains($data['rango'], 'PROMEDIO'))
                                                bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                            @else
                                                bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                            @endif">
                                            {{ $data['rango'] }}
                                        </span>
                                    </td>
                                    <td class="border px-3 py-2
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $data['interpretacion'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>


                <!-- Gráfica mejorada -->
                <div class="bg-gray-100 border border-gray-300
                            dark:bg-gray-700/60 dark:border-gray-600
                            p-4 rounded-lg mb-6">
                    <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-gray-100">
                        Gráfica de desempeño por serie
                    </h3>
                    <canvas id="termanChart" height="120"></canvas>
                </div>

                <!-- Tabla de rangos de CI -->
                <div class="bg-gray-100 border border-gray-300
                            dark:bg-gray-700/60 dark:border-gray-600
                            p-4 rounded-lg mb-6">
                    <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-gray-100">
                        Tabla de Diagnóstico CI
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-7 gap-2 text-xs">
                        <div class="bg-purple-200 dark:bg-purple-900 p-2 rounded text-center">
                            <strong>≥121</strong><br>SUPERIOR
                        </div>
                        <div class="bg-blue-200 dark:bg-blue-900 p-2 rounded text-center">
                            <strong>111-120</strong><br>SUPERIOR AL TÉRMINO MEDIO
                        </div>
                        <div class="bg-green-200 dark:bg-green-900 p-2 rounded text-center">
                            <strong>90-110</strong><br>PROMEDIO
                        </div>
                        <div class="bg-yellow-200 dark:bg-yellow-900 p-2 rounded text-center">
                            <strong>80-89</strong><br>INFERIOR AL TÉRMINO MEDIO
                        </div>
                        <div class="bg-orange-200 dark:bg-orange-900 p-2 rounded text-center">
                            <strong>70-79</strong><br>DEFICIENCIA MENTAL SUPERFICIAL
                        </div>
                        <div class="bg-red-100 dark:bg-red-900 p-2 rounded text-center">
                            <strong>50-69</strong><br>DEFICIENCIA MENTAL MEDIA
                        </div>
                        <div class="bg-red-200 dark:bg-red-900 p-2 rounded text-center">
                            <strong><49</strong><br>DEFICIENCIA MENTAL PROFUNDA
                        </div>
                    </div>
                </div>

                <!-- Respuestas detalladas -->
                <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-gray-100">
                    Respuestas del alumno
                </h3>

                <div class="overflow-x-auto mb-6">
                    <table class="w-full text-sm border border-gray-300 dark:border-gray-600">
                        <thead class="bg-gray-200 text-gray-900
                                     dark:bg-gray-700 dark:text-gray-100">
                            <tr>
                                <th class="border px-2 py-2 border-gray-300 dark:border-gray-600">#</th>
                                <th class="border px-2 py-2 border-gray-300 dark:border-gray-600">Serie</th>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Pregunta</th>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Respuesta</th>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Correcta</th>
                                <th class="border px-3 py-2 border-gray-300 dark:border-gray-600">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($detallePreguntas as $pregunta)
                                <tr class="hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                    <td class="border px-2 py-1 text-center
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $pregunta['numero'] }}
                                    </td>
                                    <td class="border px-2 py-1 text-center
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $pregunta['serie'] }}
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
                                    <td class="border px-3 py-1 text-center
                                               text-gray-900 dark:text-gray-200
                                               border-gray-300 dark:border-gray-600">
                                        {{ $pregunta['correcta'] }}
                                    </td>
                                    <td class="border px-3 py-1 text-center
                                               border-gray-300 dark:border-gray-600">
                                        @if($pregunta['es_correcta'])
                                            <span class="text-green-600 dark:text-green-400 font-bold">✓</span>
                                        @else
                                            <span class="text-red-600 dark:text-red-400 font-bold">✗</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-gray-600 dark:text-gray-300">
                                        No hay preguntas registradas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Leyenda de calificación -->
                <div class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-300 dark:border-yellow-700 rounded-lg p-4 mb-6">
                    <h4 class="font-semibold text-yellow-800 dark:text-yellow-200 mb-2">Notas de calificación:</h4>
                    <ul class="text-xs text-yellow-700 dark:text-yellow-300 list-disc list-inside space-y-1">
                        <li>Series II, V, X: Cada acierto vale 2 puntos</li>
                        <li>Series III, VI, VIII: Se resta el número de respuestas incorrectas</li>
                        <li>Preguntas de doble respuesta: Se requiere que AMBAS sean correctas para obtener el punto</li>
                        <li>Porcentaje de eficiencia = (Aciertos / Total preguntas) × 100</li>
                        <li>CI = (Edad Mental en meses / 192) × 100 para mayores de 16 años</li>
                    </ul>
                </div>

                <!-- Botones de acción -->
                     <div class="mt-6 text-right">
                    <a href="{{ route('terman.pdf', [$alumno->id, $intento->id]) }}"
                       class="inline-flex items-center space-x-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-file-pdf"></i>
                        <span>Generar Informe Completo PDF</span>
                    </a>
                </div>

            </div>
        </main>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
         const ctx = document.getElementById('termanChart');

    // Asegurar el orden correcto de las series
    const ordenSeries = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
    
    // Obtener los resultados en el orden correcto
    const resultados = @json($resultados);
    
    const labels = ordenSeries.filter(serie => resultados[serie]);
    const dataValues = labels.map(serie => resultados[serie].puntaje);
    const maxPosible = {
        'I': 16, 'II': 22, 'III': 30, 'IV': 18, 'V': 24,
        'VI': 20, 'VII': 20, 'VIII': 17, 'IX': 18, 'X': 22
    };
    const maxValues = labels.map(serie => maxPosible[serie]);

    
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Puntaje obtenido',
                        data: dataValues,
                        backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        borderColor: 'rgb(54, 162, 235)',
                        borderWidth: 1
                    },
                    
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: { 
                            color: '#e5e7eb',
                            font: { size: 11 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.dataset.label.includes('máximo')) {
                                    label += context.raw;
                                } else {
                                    label += context.raw + ' puntos';
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: { 
                            color: '#e5e7eb',
                            font: { size: 11 }
                        },
                        grid: { color: '#374151' }
                    },
                    y: {
                        beginAtZero: true,
                        max: 30,
                        ticks: { 
                            stepSize: 5,
                            color: '#e5e7eb',
                            font: { size: 11 }
                        },
                        grid: { color: '#374151' }
                    }
                }
            }
        });
    </script>
</x-app-layout>