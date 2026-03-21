<x-app-layout>
    @php
        $hideSidebar = Route::is('profile.edit') || Route::is('user.edit') || Route::is('profile.update');
    @endphp

    <div class="flex">
        @unless($hideSidebar)
            <x-sidebar />
        @endunless
        
        <main class="ml-0 lg:ml-64 flex-1 p-3 sm:p-4 md:p-6 bg-gray-100 dark:bg-gray-900 min-h-screen transition-colors duration-300">
            <div class="max-w-7xl mx-auto">
                <!-- Header -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 mb-4 sm:mb-6 transition-colors duration-300">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-3">
                            <div class="mb-3 lg:mb-0">
                                <h2 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-gray-100 transition-colors duration-300">
                                    Cuestionario de Anamnesis
                                </h2>
                                <div class="flex flex-wrap items-center mt-2 gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <span class="flex items-center">
                                        <i class="fas fa-user mr-1 text-sm"></i>
                                        {{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}
                                    </span>
                                    <span class="hidden sm:inline">|</span>
                                    <span class="flex items-center">
                                        <i class="fas fa-calendar-alt mr-1 text-sm"></i>
                                        Fecha: {{ $anamnesis->fecha_cuestionario->format('d/m/Y') }}
                                    </span>
                                    <span class="hidden sm:inline">|</span>
                                    <span class="flex items-center">
                                        <i class="fas fa-birthday-cake mr-1 text-sm"></i>
                                        Edad: {{ $edad }} años
                                    </span>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto no-print">
                                <a href="{{ route('anamnesis.index', $alumno->id) }}" 
                                   class="px-4 py-2 bg-gray-500 dark:bg-gray-700 text-white rounded-md hover:bg-gray-600 dark:hover:bg-gray-600 
                                          transition-colors duration-300 text-sm flex items-center justify-center">
                                    <i class="fas fa-list mr-2"></i>Historial
                                </a>
                                <a href="{{ route('psico.show', $alumno->id) }}" 
                                   class="px-4 py-2 bg-gray-500 dark:bg-gray-700 text-white rounded-md hover:bg-gray-600 dark:hover:bg-gray-600 
                                          transition-colors duration-300 text-sm flex items-center justify-center w-full sm:w-auto">
                                    <i class="fas fa-arrow-left mr-2"></i>Volver al Alumno
                                </a>
                                
                                <!-- Botón para exportar/descargar PDF -->
                                <button type="button" 
                                        onclick="mostrarOpcionesExportar()"
                                        class="px-4 py-2 bg-purple-600 dark:bg-purple-700 text-white rounded-md hover:bg-purple-700 dark:hover:bg-purple-600 
                                               transition-colors duration-300 text-sm flex items-center justify-center w-full sm:w-auto">
                                    <i class="fas fa-file-pdf mr-2"></i>Exportar PDF
                                </button>
                                
                                <!-- Botón de impresión tradicional (opcional) -->
                                <!-- <button onclick="window.print()" 
                                        class="px-4 py-2 bg-blue-600 dark:bg-blue-700 text-white rounded-md hover:bg-blue-700 dark:hover:bg-blue-600 
                                               transition-colors duration-300 text-sm flex items-center justify-center w-full sm:w-auto">
                                    <i class="fas fa-print mr-2"></i>Imprimir
                                </button> -->
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal para opciones de exportación --}}
                <div id="exportModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-auto transform transition-all">
                        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">Exportar Anamnesis</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Selecciona cómo quieres exportar este cuestionario de anamnesis
                            </p>
                        </div>
                        
                        <div class="p-6">
                            <form id="exportForm" action="{{ route('anamnesis.exportar.pdf', $anamnesis->id) }}" method="GET">
                                <div class="space-y-6">
                                    <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                                        <div class="flex items-start">
                                            <i class="fas fa-info-circle text-blue-600 dark:text-blue-400 mt-1 mr-3"></i>
                                            <div>
                                                <h4 class="font-medium text-blue-800 dark:text-blue-300 mb-1">Información del documento</h4>
                                                <ul class="text-sm text-blue-700 dark:text-blue-400 space-y-1">
                                                    <li><strong>Alumno:</strong> {{ $alumno->nombre }} {{ $alumno->apellido_paterno }}</li>
                                                    <li><strong>Fecha:</strong> {{ $anamnesis->fecha_cuestionario->format('d/m/Y') }}</li>
                                                    <li><strong>Edad:</strong> {{ $edad }} años</li>
                                                    <li><strong>Curso:</strong> {{ $anamnesis->curso_actual ?? 'No especificado' }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">
                                            <i class="fas fa-download mr-2 text-purple-600 dark:text-purple-400"></i>
                                            Opciones de exportación:
                                        </label>
                                        
                                        <div class="space-y-3">
                                            <label class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer transition-colors duration-200">
                                                <input type="radio" name="action" value="view" checked 
                                                       class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 dark:border-gray-600 mr-3">
                                                <div class="flex-1">
                                                    <div class="font-medium text-gray-900 dark:text-gray-100">Ver en el navegador</div>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                        Abre el PDF directamente en tu navegador
                                                    </p>
                                                </div>
                                                <i class="fas fa-eye text-gray-400 dark:text-gray-500 ml-2"></i>
                                            </label>
                                            
                                            <label class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer transition-colors duration-200">
                                                <input type="radio" name="action" value="download" 
                                                       class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 dark:border-gray-600 mr-3">
                                                <div class="flex-1">
                                                    <div class="font-medium text-gray-900 dark:text-gray-100">Descargar archivo PDF</div>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                        Guarda el PDF en tu dispositivo
                                                    </p>
                                                </div>
                                                <i class="fas fa-download text-gray-400 dark:text-gray-500 ml-2"></i>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-yellow-50 dark:bg-yellow-900/20 p-3 rounded-lg">
                                        <p class="text-xs text-yellow-800 dark:text-yellow-300">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>
                                            El PDF incluirá toda la información del cuestionario en un formato optimizado para impresión.
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <button type="button" 
                                            onclick="ocultarExportModal()"
                                            class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg 
                                                   hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300 text-sm font-medium">
                                        Cancelar
                                    </button>
                                    <button type="submit" 
                                            class="px-4 py-2 bg-purple-600 hover:bg-purple-700 dark:bg-purple-700 dark:hover:bg-purple-600 
                                                   text-white rounded-lg flex items-center transition-colors duration-300 text-sm font-medium">
                                        <i class="fas fa-file-export mr-2"></i>
                                        Exportar Anamnesis
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Contenido del cuestionario -->
                <div class="space-y-4 sm:space-y-6">
                    <!-- SECCIÓN 1: IDENTIFICACIÓN -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 border-b border-gray-200 dark:border-gray-700 pb-2 transition-colors duration-300">
                            1. IDENTIFICACIÓN DEL ALUMNO
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 transition-colors duration-300">Fecha del cuestionario</label>
                                <p class="text-sm sm:text-base text-gray-900 dark:text-gray-100 font-medium">{{ $anamnesis->fecha_cuestionario->format('d/m/Y') }}</p>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 transition-colors duration-300">Nombre</label>
                                <p class="text-sm sm:text-base text-gray-900 dark:text-gray-100">{{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}</p>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 transition-colors duration-300">Fecha de nacimiento</label>
                                <p class="text-sm sm:text-base text-gray-900 dark:text-gray-100">{{ $alumno->fecha_nacimiento->format('d/m/Y') }}</p>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 transition-colors duration-300">Edad</label>
                                <p class="text-sm sm:text-base text-gray-900 dark:text-gray-100 font-medium">{{ $edad }} años</p>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 transition-colors duration-300">Curso actual</label>
                                <p class="text-sm sm:text-base text-gray-900 dark:text-gray-100">{{ $anamnesis->curso_actual ?? 'No especificado' }}</p>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 transition-colors duration-300">Repitencia</label>
                                <p class="flex items-center">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $anamnesis->repitencia == 'si' ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' : 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' }}">
                                        {{ $anamnesis->repitencia == 'si' ? 'SÍ' : 'NO' }}
                                    </span>
                                    @if($anamnesis->repitencia == 'si')
                                        <span class="text-gray-700 dark:text-gray-300 ml-2 text-sm">({{ $anamnesis->repitencia_curso }}, {{ $anamnesis->repitencia_anio }})</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: ANTECEDENTES FAMILIARES -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 border-b border-gray-200 dark:border-gray-700 pb-2 transition-colors duration-300">
                            2. ANTECEDENTES FAMILIARES
                        </h3>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                            <div class="space-y-3 sm:space-y-4">
                                @php
                                    $familiares = [
                                        'numero_hijos' => 'Número de hijos',
                                        'lugar_ocupado' => 'Lugar que ocupa el alumno',
                                        'personas_vive' => 'Personas con quien vive el alumno',
                                        'persona_responsable' => 'Persona responsable del alumno'
                                    ];
                                @endphp
                                
                                @foreach($familiares as $key => $label)
                                    @if($anamnesis->$key)
                                        <div class="space-y-1">
                                            <label class="block text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 transition-colors duration-300">{{ $label }}</label>
                                            <p class="text-sm sm:text-base text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $anamnesis->$key }}</p>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            
                            <div class="space-y-4 sm:space-y-6">
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-3 sm:p-4 bg-gray-50 dark:bg-gray-900/50">
                                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-2 sm:mb-3">Antecedentes del padre</h4>
                                    <div class="space-y-2 sm:space-y-3">
                                        @php
                                            $padre = [
                                                'padre_nombre' => 'Nombre',
                                                'padre_edad' => 'Edad',
                                                'padre_escolaridad' => 'Escolaridad',
                                                'padre_ocupacion' => 'Ocupación'
                                            ];
                                        @endphp
                                        
                                        @foreach($padre as $key => $label)
                                            @if($anamnesis->$key)
                                                <p class="flex flex-col sm:flex-row sm:items-center text-sm">
                                                    <span class="text-gray-500 dark:text-gray-400 w-24 sm:w-32">{{ $label }}:</span>
                                                    <span class="font-medium text-gray-900 dark:text-gray-100">{{ $anamnesis->$key }}</span>
                                                </p>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-3 sm:p-4 bg-gray-50 dark:bg-gray-900/50">
                                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-2 sm:mb-3">Antecedentes de la madre</h4>
                                    <div class="space-y-2 sm:space-y-3">
                                        @php
                                            $madre = [
                                                'madre_nombre' => 'Nombre',
                                                'madre_edad' => 'Edad',
                                                'madre_escolaridad' => 'Escolaridad',
                                                'madre_ocupacion' => 'Ocupación'
                                            ];
                                        @endphp
                                        
                                        @foreach($madre as $key => $label)
                                            @if($anamnesis->$key)
                                                <p class="flex flex-col sm:flex-row sm:items-center text-sm">
                                                    <span class="text-gray-500 dark:text-gray-400 w-24 sm:w-32">{{ $label }}:</span>
                                                    <span class="font-medium text-gray-900 dark:text-gray-100">{{ $anamnesis->$key }}</span>
                                                </p>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: RELACIONES FAMILIARES -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 border-b border-gray-200 dark:border-gray-700 pb-2 transition-colors duration-300">
                            3. RELACIONES FAMILIARES
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                            @php
                                $relaciones = [
                                    'madre' => 'Con la madre',
                                    'padre' => 'Con el padre', 
                                    'hermanos' => 'Con los hermanos',
                                    'otros' => 'Con otros familiares'
                                ];
                                $colores = [
                                    'excelente' => 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300',
                                    'buena' => 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300',
                                    'regular' => 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300',
                                    'mala' => 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300'
                                ];
                            @endphp
                            
                            @foreach($relaciones as $key => $label)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-3 sm:p-4">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">{{ $label }}</label>
                                    @if($anamnesis->{"relacion_$key"})
                                        <span class="px-2 sm:px-3 py-1 text-xs sm:text-sm font-semibold rounded-full {{ $colores[$anamnesis->{"relacion_$key"}] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' }}">
                                            {{ strtoupper($anamnesis->{"relacion_$key"}) }}
                                        </span>
                                    @else
                                        <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400">No especificado</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- SECCIÓN 4: ANTECEDENTES ESCOLARES -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 border-b border-gray-200 dark:border-gray-700 pb-2 transition-colors duration-300">
                            4. ANTECEDENTES ESCOLARES
                        </h3>
                        <div class="space-y-4 sm:space-y-6">
                            @php
                                $escolares = [
                                    ['campo' => 'sala_cuna', 'edad' => 'edad_ingreso_sala', 'label' => 'Sala cuna y/o Jardín Infantil'],
                                    ['campo' => 'prebasica', 'edad' => 'edad_ingreso_prebasica', 'label' => 'Prebásica'],
                                    ['campo' => 'basica', 'edad' => 'edad_ingreso_basica', 'label' => 'Educación Básica']
                                ];
                            @endphp
                            
                            @foreach($escolares as $item)
                                @if($anamnesis->{$item['campo']} || $anamnesis->{$item['edad']})
                                    <div class="border-l-4 border-blue-500 dark:border-blue-600 pl-3 sm:pl-4 py-2">
                                        <h4 class="font-medium text-gray-700 dark:text-gray-300 text-sm sm:text-base">{{ $item['label'] }}</h4>
                                        <p class="text-gray-900 dark:text-gray-100 mt-1 text-sm sm:text-base">{{ $anamnesis->{$item['campo']} ?? 'No especificado' }}</p>
                                        @if($anamnesis->{$item['edad']})
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-1">
                                                <span class="font-medium">Edad ingreso:</span> {{ $anamnesis->{$item['edad']} }}
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                            
                            @if($anamnesis->cambios_colegio)
                                <div class="space-y-1">
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Cambios de colegio</label>
                                    <p class="text-gray-900 dark:text-gray-100 whitespace-pre-line text-sm sm:text-base">{{ $anamnesis->cambios_colegio }}</p>
                                </div>
                            @endif
                            
                            @if($anamnesis->colegio_anterior)
                                <div class="space-y-1">
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Antecedentes del colegio anterior</label>
                                    <p class="text-gray-900 dark:text-gray-100 whitespace-pre-line text-sm sm:text-base">{{ $anamnesis->colegio_anterior }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- SECCIÓN 5: ANTECEDENTES PRENATALES -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 border-b border-gray-200 dark:border-gray-700 pb-2 transition-colors duration-300">
                            5. ANTECEDENTES PRENATALES (período de embarazo)
                        </h3>
                        <div class="space-y-3 sm:space-y-4">
                            @php
                                $prenatales = [
                                    'embarazo_enfermedades' => 'Enfermedades de la madre',
                                    'embarazo_medicamentos' => 'Medicamentos',
                                    'embarazo_perdida' => 'Síntomas de pérdida',
                                    'embarazo_nutricional' => 'Estado nutricional',
                                    'embarazo_emocional' => 'Estado emocional'
                                ];
                            @endphp
                            
                            @foreach($prenatales as $key => $label)
                                @if($anamnesis->$key)
                                    <div class="space-y-1">
                                        <label class="block text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400">{{ $label }}</label>
                                        <p class="text-sm sm:text-base text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $anamnesis->$key }}</p>
                                    </div>
                                @endif
                            @endforeach
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                                @php
                                    $parto = [
                                        'parto_semanas' => 'Parto (semanas)',
                                        'parto_peso' => 'Peso',
                                        'parto_talla' => 'Talla',
                                        'parto_apgar' => 'Apgar'
                                    ];
                                @endphp
                                
                                @foreach($parto as $key => $label)
                                    @if($anamnesis->$key)
                                        <div class="space-y-1">
                                            <label class="block text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400">{{ $label }}</label>
                                            <p class="text-sm sm:text-base text-gray-900 dark:text-gray-100 font-medium">{{ $anamnesis->$key }}</p>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            
                            @if($anamnesis->parto_problemas)
                                <div class="space-y-1">
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Problemas durante el parto</label>
                                    <p class="text-gray-900 dark:text-gray-100 whitespace-pre-line text-sm sm:text-base">{{ $anamnesis->parto_problemas }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- SECCIÓN 6: ANTECEDENTES POSTNATALES -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 border-b border-gray-200 dark:border-gray-700 pb-2 transition-colors duration-300">
                            6. ANTECEDENTES POSTNATALES
                        </h3>
                        <div class="space-y-4 sm:space-y-6">
                            @if($anamnesis->postnatal_tratamientos)
                                <div class="space-y-1">
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Tratamientos posteriores al parto</label>
                                    <p class="text-gray-900 dark:text-gray-100 whitespace-pre-line text-sm sm:text-base">{{ $anamnesis->postnatal_tratamientos }}</p>
                                </div>
                            @endif
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Enfermedades importantes</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                                    @php
                                        $enfermedades = [
                                            'encefalitis' => 'Encefalitis',
                                            'meningitis' => 'Meningitis',
                                            'poliomielitis' => 'Poliomielitis',
                                            'tuberculosis' => 'Tuberculosis',
                                            'hepatitis' => 'Hepatitis',
                                            'perdida_conciencia' => 'Pérdida de conciencia'
                                        ];
                                    @endphp
                                    
                                    @foreach($enfermedades as $key => $label)
                                        @if($anamnesis->{'postnatal_' . $key} == 'si')
                                            <div class="flex items-center">
                                                <i class="fas fa-check-circle text-red-500 dark:text-red-400 mr-2"></i>
                                                <span class="text-gray-700 dark:text-gray-300 text-sm">{{ $label }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            
                            @if($anamnesis->postnatal_operaciones)
                                <div class="space-y-1">
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Operaciones y hospitalizaciones</label>
                                    <p class="text-gray-900 dark:text-gray-100 whitespace-pre-line text-sm sm:text-base">{{ $anamnesis->postnatal_operaciones }}</p>
                                </div>
                            @endif
                            
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Problemas de visión</label>
                                    <p class="mt-1">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $anamnesis->postnatal_problemas_vision == 'si' ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' : 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' }}">
                                            {{ $anamnesis->postnatal_problemas_vision == 'si' ? 'SÍ' : 'NO' }}
                                        </span>
                                        
                                        @if($anamnesis->postnatal_problemas_vision == 'si')
                                            <div class="mt-2 space-y-2">
                                                <div>
                                                    <span class="text-gray-600 dark:text-gray-400 text-sm">¿Usa anteojos?</span>
                                                    <span class="ml-2 font-medium text-gray-900 dark:text-gray-100">{{ $anamnesis->postnatal_anteojos == 'si' ? 'Sí' : 'No' }}</span>
                                                </div>
                                                @if($anamnesis->postnatal_tipo_anteojos)
                                                    <div>
                                                        <span class="text-gray-600 dark:text-gray-400 text-sm">Tipo:</span>
                                                        <span class="ml-2 font-medium text-gray-900 dark:text-gray-100">{{ $anamnesis->postnatal_tipo_anteojos }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    </p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Problemas de audición</label>
                                    <p class="mt-1">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $anamnesis->postnatal_problemas_audicion == 'si' ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' : 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' }}">
                                            {{ $anamnesis->postnatal_problemas_audicion == 'si' ? 'SÍ' : 'NO' }}
                                        </span>
                                        
                                        @if($anamnesis->postnatal_problemas_audicion == 'si' && $anamnesis->postnatal_tipo_audicion)
                                            <div class="mt-2">
                                                <span class="text-gray-600 dark:text-gray-400 text-sm">Tipo:</span>
                                                <span class="ml-2 font-medium text-gray-900 dark:text-gray-100">{{ $anamnesis->postnatal_tipo_audicion }}</span>
                                            </div>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 7: DESARROLLO PSICOMOTOR -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 border-b border-gray-200 dark:border-gray-700 pb-2 transition-colors duration-300">
                            7. DESARROLLO PSICOMOTOR
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                            @php
                                $psicomotor = [
                                    'controlo_cabeza' => 'Controló la cabeza',
                                    'se_sento' => 'Se sentó',
                                    'se_paro' => 'Se paró',
                                    'camino' => 'Caminó',
                                    'controlo_esfinter' => 'Controló esfínter',
                                    'durmiro_solo' => 'Durmió solo'
                                ];
                            @endphp
                            
                            @foreach($psicomotor as $key => $label)
                                @if($anamnesis->$key)
                                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-3">
                                        <label class="block text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400">{{ $label }}</label>
                                        <p class="mt-1 text-gray-900 dark:text-gray-100 font-medium text-sm sm:text-base">{{ $anamnesis->$key }}</p>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- SECCIÓN 8: DESARROLLO DEL LENGUAJE -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 border-b border-gray-200 dark:border-gray-700 pb-2 transition-colors duration-300">
                            8. DESARROLLO DEL LENGUAJE
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                            @if($anamnesis->primeras_palabras)
                                <div class="space-y-1">
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Dijo primeras palabras</label>
                                    <p class="text-gray-900 dark:text-gray-100 font-medium text-sm sm:text-base">{{ $anamnesis->primeras_palabras }}</p>
                                </div>
                            @endif
                            
                            @if($anamnesis->oraciones)
                                <div class="space-y-1">
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Dijo oraciones</label>
                                    <p class="text-gray-900 dark:text-gray-100 font-medium text-sm sm:text-base">{{ $anamnesis->oraciones }}</p>
                                </div>
                            @endif
                            
                            @if($anamnesis->comprendio_instrucciones)
                                <div class="space-y-1">
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Comprendió instrucciones</label>
                                    <p class="text-gray-900 dark:text-gray-100 font-medium text-sm sm:text-base">{{ $anamnesis->comprendio_instrucciones }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- SECCIÓN 9: EVALUACIONES ANTERIORES -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 border-b border-gray-200 dark:border-gray-700 pb-2 transition-colors duration-300">
                            9. EVALUACIONES ANTERIORES
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                            @php
                                $evaluaciones = [
                                    'neurologica' => 'Neurológica',
                                    'psicologica' => 'Psicológica',
                                    'psiquiatrica' => 'Psiquiátrica',
                                    'psicopedagogica' => 'Psicopedagógica'
                                ];
                            @endphp
                            
                            @foreach($evaluaciones as $key => $label)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-3 sm:p-4">
                                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-2 text-sm sm:text-base">{{ $label }}</h4>
                                    
                                    @if($anamnesis->{'eval_' . $key} == 'si')
                                        <div class="flex items-center">
                                            <i class="fas fa-check-circle text-red-500 dark:text-red-400 mr-2"></i>
                                            <span class="font-medium text-gray-800 dark:text-gray-200">SÍ</span>
                                        </div>
                                        
                                        @if($anamnesis->{'eval_' . $key . '_fecha'})
                                            <div class="mt-2">
                                                <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Fecha:</span>
                                                <span class="ml-2 font-medium text-gray-900 dark:text-gray-100 text-sm">{{ $anamnesis->{'eval_' . $key . '_fecha'} }}</span>
                                            </div>
                                        @endif
                                    @else
                                        <div class="flex items-center">
                                            <i class="fas fa-times-circle text-green-500 dark:text-green-400 mr-2"></i>
                                            <span class="font-medium text-gray-800 dark:text-gray-200">NO</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- SECCIÓN 10: HÁBITOS -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 border-b border-gray-200 dark:border-gray-700 pb-2 transition-colors duration-300">
                            10. HÁBITOS
                        </h3>
                        <div class="space-y-4 sm:space-y-6">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">¿Tiene problemas para dormir?</label>
                                    <p class="mt-1">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $anamnesis->problemas_dormir == 'si' ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' : 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' }}">
                                            {{ $anamnesis->problemas_dormir == 'si' ? 'SÍ' : 'NO' }}
                                        </span>
                                        
                                        @if($anamnesis->horas_sueno)
                                            <div class="mt-2">
                                                <span class="text-gray-600 dark:text-gray-400 text-sm">Horas de sueño:</span>
                                                <span class="ml-2 font-medium text-gray-900 dark:text-gray-100">{{ $anamnesis->horas_sueno }}</span>
                                            </div>
                                        @endif
                                    </p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">¿Posee hábitos de estudio?</label>
                                    <p class="mt-1">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $anamnesis->habitos_estudio == 'si' ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' }}">
                                            {{ $anamnesis->habitos_estudio == 'si' ? 'SÍ' : 'NO' }}
                                        </span>
                                        
                                        @if($anamnesis->habitos_estudio == 'si' && $anamnesis->cuales_habitos)
                                            <div class="mt-2">
                                                <span class="text-gray-600 dark:text-gray-400 text-sm">Descripción:</span>
                                                <p class="mt-1 text-gray-900 dark:text-gray-100 whitespace-pre-line text-sm">{{ $anamnesis->cuales_habitos }}</p>
                                            </div>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            
                            @if($anamnesis->actividades_intereses)
                                <div class="space-y-1">
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Actividades habituales e intereses</label>
                                    <p class="text-gray-900 dark:text-gray-100 whitespace-pre-line text-sm sm:text-base">{{ $anamnesis->actividades_intereses }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- SECCIÓN 11: OTROS -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 border-b border-gray-200 dark:border-gray-700 pb-2 transition-colors duration-300">
                            11. OTROS
                        </h3>
                        <div class="space-y-4 sm:space-y-6">
                            @if($anamnesis->autoestima_tolerancia)
                                <div class="space-y-1">
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Autoestima y tolerancia a la frustración</label>
                                    <p class="text-gray-900 dark:text-gray-100 whitespace-pre-line text-sm sm:text-base">{{ $anamnesis->autoestima_tolerancia }}</p>
                                </div>
                            @endif
                            
                            @if($anamnesis->observaciones)
                                <div class="space-y-1">
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Observaciones adicionales</label>
                                    <p class="text-gray-900 dark:text-gray-100 whitespace-pre-line text-sm sm:text-base">{{ $anamnesis->observaciones }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Información de creación -->
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4 sm:p-6 border border-gray-200 dark:border-gray-700">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 text-xs sm:text-sm text-gray-600 dark:text-gray-400">
                            <div>
                                <span class="font-medium">Creado:</span> {{ $anamnesis->created_at->format('d/m/Y H:i') }}
                            </div>
                            <div>
                                <span class="font-medium">Última actualización:</span> {{ $anamnesis->updated_at->format('d/m/Y H:i') }}
                            </div>
                            <!-- <div class="text-right">
                                <span class="font-medium">ID:</span> {{ $anamnesis->id }}
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Agregar Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            color-scheme: light dark;
        }
        
        /* Transiciones suaves para cambios de tema */
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }
        
        /* Estilos para impresión */
        @media print {
            .no-print {
                display: none !important;
            }
            main {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            .bg-gray-100, .dark\:bg-gray-900 {
                background-color: white !important;
            }
            .rounded-lg, .shadow, .shadow-md, .dark\:shadow-gray-700\/30 {
                border: 1px solid #ddd !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }
            .space-y-4 > * + *, .space-y-6 > * + * {
                margin-top: 20px !important;
            }
            .grid > * {
                break-inside: avoid;
            }
            h3 {
                page-break-after: avoid;
            }
            .border-b {
                border-bottom: 2px solid #000 !important;
            }
        }
        
        /* Mejoras de accesibilidad */
        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }
    </style>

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
        });
        
        // Funciones para el modal de exportación
        function mostrarOpcionesExportar() {
            const modal = document.getElementById('exportModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
                
                // Agregar listeners para cerrar modal
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        ocultarExportModal();
                    }
                });
                
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        ocultarExportModal();
                    }
                });
            }
        }

        function ocultarExportModal() {
            const modal = document.getElementById('exportModal');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }

        // Configurar formulario de exportación
        document.addEventListener('DOMContentLoaded', function() {
            const exportForm = document.getElementById('exportForm');
            if (exportForm) {
                // Configurar radio buttons
                const radioButtons = exportForm.querySelectorAll('input[type="radio"]');
                radioButtons.forEach(radio => {
                    radio.addEventListener('change', function() {
                        // Remover todas las clases activas
                        document.querySelectorAll('label.border-purple-300').forEach(label => {
                            label.classList.remove('border-purple-300', 'dark:border-purple-600', 'bg-purple-50', 'dark:bg-purple-900/20');
                            label.classList.add('border-gray-300', 'dark:border-gray-600');
                        });
                        
                        // Agregar clase activa al label padre
                        const parentLabel = this.closest('label');
                        if (parentLabel) {
                            parentLabel.classList.remove('border-gray-300', 'dark:border-gray-600');
                            parentLabel.classList.add('border-purple-300', 'dark:border-purple-600', 'bg-purple-50', 'dark:bg-purple-900/20');
                        }
                    });
                });
                
                // Activar el primer radio button al cargar
                const firstRadio = exportForm.querySelector('input[type="radio"]:checked');
                if (firstRadio) {
                    const parentLabel = firstRadio.closest('label');
                    if (parentLabel) {
                        parentLabel.classList.remove('border-gray-300', 'dark:border-gray-600');
                        parentLabel.classList.add('border-purple-300', 'dark:border-purple-600', 'bg-purple-50', 'dark:bg-purple-900/20');
                    }
                }
            }
        });
    </script>
</x-app-layout>