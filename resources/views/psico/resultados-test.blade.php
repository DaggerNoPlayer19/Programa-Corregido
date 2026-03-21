<x-app-layout>
    @php
        $hideSidebar = Route::is('profile.edit');
    @endphp

    <div class="flex">
        @unless($hideSidebar)
            <x-sidebar />
        @endunless

        <main class="ml-64 flex-1 p-6 bg-gray-100">
            <div class="bg-white p-6 rounded shadow">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Resultados del Test</h2>
                        <p class="text-gray-600">{{ $datosTest['nombre'] }} - {{ $alumno->nombre }} {{ $alumno->apellido_paterno }}</p>
                    </div>
                    <div class="space-x-2">
                        <a href="{{ route('psico.show', $alumno) }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Volver al Perfil</a>
                        <button onclick="generarPDF()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Generar PDF</button>
                    </div>
                </div>

                <!-- Resumen General -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                        <h3 class="font-semibold text-blue-800">Puntaje Total</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ $resultadosAlumno['puntaje_total'] }}/100</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                        <h3 class="font-semibold text-green-800">Percentil</h3>
                        <p class="text-3xl font-bold text-green-600">{{ $resultadosAlumno['percentil'] }}%</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                        <h3 class="font-semibold text-purple-800">Interpretación</h3>
                        <p class="text-lg text-purple-600">{{ $resultadosAlumno['interpretacion'] }}</p>
                    </div>
                </div>

                <!-- Preguntas y Respuestas -->
                <div class="mb-8">
                    <h3 class="text-xl font-bold mb-4 text-gray-800">Detalle de Respuestas</h3>
                    <div class="space-y-4">
                        @foreach($datosTest['preguntas'] as $index => $pregunta)
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-800 mb-2">
                                        {{ $index + 1 }}. {{ $pregunta['texto'] }}
                                    </h4>
                                    <div class="bg-gray-100 p-3 rounded mt-2">
                                        <span class="font-medium text-gray-700">Respuesta del alumno:</span>
                                        <span class="ml-2 text-gray-900">
                                            @if($pregunta['tipo'] === 'numerico')
                                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm font-bold">
                                                    {{ $resultadosAlumno['puntajes'][$index] }}/10
                                                </span>
                                            @else
                                                "{{ $resultadosAlumno['puntajes'][$index] }}"
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Gráficas -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Gráfica de Barras -->
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">Resultados por Categoría</h3>
                        <div class="h-64">
                            <canvas id="graficaBarras"></canvas>
                        </div>
                    </div>

                    <!-- Gráfica de Telaraña -->
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">Perfil de Competencias</h3>
                        <div class="h-64">
                            <canvas id="graficaTelaraña"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Botón PDF -->
                <div class="text-center">
                    <button onclick="generarPDF()" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold">
                        📄 Generar Reporte PDF
                    </button>
                </div>
            </div>
        </main>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Datos para las gráficas
        const categorias = @json($datosTest['categorias']);
        const puntajes = [85, 78, 82, 76, 80]; // Datos de ejemplo

        // Gráfica de Barras
        const ctxBarras = document.getElementById('graficaBarras').getContext('2d');
        new Chart(ctxBarras, {
            type: 'bar',
            data: {
                labels: categorias,
                datasets: [{
                    label: 'Puntaje',
                    data: puntajes,
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderColor: [
                        'rgb(59, 130, 246)',
                        'rgb(16, 185, 129)',
                        'rgb(245, 158, 11)',
                        'rgb(139, 92, 246)',
                        'rgb(239, 68, 68)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });

        // Gráfica de Telaraña (Radar)
        const ctxTelaraña = document.getElementById('graficaTelaraña').getContext('2d');
        new Chart(ctxTelaraña, {
            type: 'radar',
            data: {
                labels: categorias,
                datasets: [{
                    label: 'Competencias',
                    data: puntajes,
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    borderColor: 'rgb(59, 130, 246)',
                    pointBackgroundColor: 'rgb(59, 130, 246)',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: 'rgb(59, 130, 246)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });

        
    </script>
</x-app-layout>