<x-app-layout>
    @php $hideSidebar = Route::is('profile.edit'); @endphp

    <div class="flex">
        @unless($hideSidebar)
            <x-sidebar />
        @endunless

        <main class="ml-64 flex-1 p-6 bg-gray-100">
            <div class="bg-white p-6 rounded shadow">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold">Editar Cuestionario de Anamnesis</h2>
                        <p class="text-gray-600">Alumno: {{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}</p>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('anamnesis.show', $anamnesis->id) }}" 
                           class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                            ← Cancelar
                        </a>
                        <a href="{{ route('psico.show', $alumno->id) }}" 
                           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Volver al alumno
                        </a>
                    </div>
                </div>

                @if($errors->any())
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Corrige los siguientes errores:</h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <ul class="list-disc pl-5 space-y-1">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('anamnesis.update', $anamnesis->id) }}" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <!-- SECCIÓN 1: IDENTIFICACIÓN -->
                    <div class="border rounded p-6">
                        <h3 class="text-lg font-bold mb-4 text-blue-700">1. IDENTIFICACIÓN DEL ALUMNO</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Fecha del cuestionario *</label>
                                <input type="date" name="fecha_cuestionario" 
                                       value="{{ old('fecha_cuestionario', $anamnesis->fecha_cuestionario->format('Y-m-d')) }}"
                                       required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nombre</label>
                                <input type="text" value="{{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}"
                                       readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Fecha de nacimiento</label>
                                <input type="text" value="{{ $alumno->fecha_nacimiento->format('d/m/Y') }}"
                                       readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Edad</label>
                                <input type="text" value="{{ $edad }} años"
                                       readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Curso actual</label>
                                <input type="text" name="curso_actual" 
                                       value="{{ old('curso_actual', $anamnesis->curso_actual) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Repitencia</label>
                                <div class="mt-2 space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="repitencia" value="si" 
                                               {{ old('repitencia', $anamnesis->repitencia) == 'si' ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <span class="ml-2">Sí</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="repitencia" value="no" 
                                               {{ old('repitencia', $anamnesis->repitencia) == 'no' ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <span class="ml-2">No</span>
                                    </label>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Curso repetido</label>
                                <input type="text" name="repitencia_curso" 
                                       value="{{ old('repitencia_curso', $anamnesis->repitencia_curso) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Año de repitencia</label>
                                <input type="text" name="repitencia_anio" 
                                       value="{{ old('repitencia_anio', $anamnesis->repitencia_anio) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: ANTECEDENTES FAMILIARES -->
                    <div class="border rounded p-6">
                        <h3 class="text-lg font-bold mb-4 text-blue-700">2. ANTECEDENTES FAMILIARES</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Número de hijos</label>
                                    <input type="number" name="numero_hijos" min="1"
                                           value="{{ old('numero_hijos', $anamnesis->numero_hijos) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Lugar que ocupa el alumno</label>
                                    <input type="text" name="lugar_ocupado" 
                                           value="{{ old('lugar_ocupado', $anamnesis->lugar_ocupado) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Personas con quien vive el alumno</label>
                                    <textarea name="personas_vive" rows="3"
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('personas_vive', $anamnesis->personas_vive) }}</textarea>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Persona responsable del alumno</label>
                                    <input type="text" name="persona_responsable" 
                                           value="{{ old('persona_responsable', $anamnesis->persona_responsable) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                            
                            <div class="space-y-6">
                                <div class="border p-4 rounded">
                                    <h4 class="font-medium mb-3">Antecedentes del padre</h4>
                                    <div class="space-y-3">
                                        <input type="text" name="padre_nombre" placeholder="Nombre"
                                               value="{{ old('padre_nombre', $anamnesis->padre_nombre) }}"
                                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <input type="number" name="padre_edad" placeholder="Edad"
                                               value="{{ old('padre_edad', $anamnesis->padre_edad) }}"
                                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <input type="text" name="padre_escolaridad" placeholder="Escolaridad"
                                               value="{{ old('padre_escolaridad', $anamnesis->padre_escolaridad) }}"
                                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <input type="text" name="padre_ocupacion" placeholder="Ocupación"
                                               value="{{ old('padre_ocupacion', $anamnesis->padre_ocupacion) }}"
                                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                </div>
                                
                                <div class="border p-4 rounded">
                                    <h4 class="font-medium mb-3">Antecedentes de la madre</h4>
                                    <div class="space-y-3">
                                        <input type="text" name="madre_nombre" placeholder="Nombre"
                                               value="{{ old('madre_nombre', $anamnesis->madre_nombre) }}"
                                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <input type="number" name="madre_edad" placeholder="Edad"
                                               value="{{ old('madre_edad', $anamnesis->madre_edad) }}"
                                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <input type="text" name="madre_escolaridad" placeholder="Escolaridad"
                                               value="{{ old('madre_escolaridad', $anamnesis->madre_escolaridad) }}"
                                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <input type="text" name="madre_ocupacion" placeholder="Ocupación"
                                               value="{{ old('madre_ocupacion', $anamnesis->madre_ocupacion) }}"
                                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: RELACIONES FAMILIARES -->
                    <div class="border rounded p-6">
                        <h3 class="text-lg font-bold mb-4 text-blue-700">3. RELACIONES FAMILIARES</h3>
                        <p class="text-sm text-gray-600 mb-4">Valore la relación del alumno:</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            @php
                                $relaciones = ['madre', 'padre', 'hermanos', 'otros'];
                                $labels = [
                                    'madre' => 'Con la madre',
                                    'padre' => 'Con el padre',
                                    'hermanos' => 'Con los hermanos',
                                    'otros' => 'Con otros familiares'
                                ];
                                $opciones = ['excelente' => 'EXCELENTE', 'buena' => 'BUENA', 'regular' => 'REGULAR', 'mala' => 'MALA'];
                            @endphp
                            
                            @foreach($relaciones as $relacion)
                                <div class="border p-4 rounded">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $labels[$relacion] }}</label>
                                    <div class="space-y-2">
                                        @foreach($opciones as $valor => $texto)
                                            <label class="flex items-center">
                                                <input type="radio" name="relacion_{{ $relacion }}" value="{{ $valor }}"
                                                       {{ old('relacion_'.$relacion, $anamnesis->{'relacion_'.$relacion}) == $valor ? 'checked' : '' }}
                                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                                <span class="ml-2">{{ $texto }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- SECCIÓN 4: ANTECEDENTES ESCOLARES -->
                    <div class="border rounded p-6">
                        <h3 class="text-lg font-bold mb-4 text-blue-700">4. ANTECEDENTES ESCOLARES</h3>
                        
                        <div class="space-y-6">
                            @php
                                $escolares = [
                                    'sala_cuna' => ['label' => 'Sala cuna y/o Jardín Infantil', 'edad' => 'edad_ingreso_sala'],
                                    'prebasica' => ['label' => 'Prebásica', 'edad' => 'edad_ingreso_prebasica'],
                                    'basica' => ['label' => 'Educación Básica', 'edad' => 'edad_ingreso_basica']
                                ];
                            @endphp
                            
                            @foreach($escolares as $field => $data)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">{{ $data['label'] }}</label>
                                        <textarea name="{{ $field }}" rows="2"
                                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old($field, $anamnesis->$field) }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Edad ingreso y permanencia</label>
                                        <input type="text" name="{{ $data['edad'] }}"
                                               value="{{ old($data['edad'], $anamnesis->{$data['edad']}) }}"
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                </div>
                            @endforeach
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Cambios de colegio (fecha, motivos y adaptación)</label>
                                <textarea name="cambios_colegio" rows="3"
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('cambios_colegio', $anamnesis->cambios_colegio) }}</textarea>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Antecedentes del colegio anterior</label>
                                <textarea name="colegio_anterior" rows="3"
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('colegio_anterior', $anamnesis->colegio_anterior) }}</textarea>
                            </div>
                        </div>
                    </div>

                                <!-- SECCIÓN 5: ANTECEDENTES PRENATALES -->
<div class="border rounded p-6">
    <h3 class="text-lg font-bold mb-4 text-blue-700">5. ANTECEDENTES PRENATALES (período de embarazo)</h3>
    
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Enfermedades de la madre</label>
                <textarea name="embarazo_enfermedades" rows="3"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('embarazo_enfermedades', $anamnesis->embarazo_enfermedades) }}</textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Medicamentos (cuáles)</label>
                <textarea name="embarazo_medicamentos" rows="3"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('embarazo_medicamentos', $anamnesis->embarazo_medicamentos) }}</textarea>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Síntomas de pérdida (mes)</label>
                <input type="text" name="embarazo_perdida" 
                       value="{{ old('embarazo_perdida', $anamnesis->embarazo_perdida) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Estado nutricional</label>
                <textarea name="embarazo_nutricional" rows="2"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('embarazo_nutricional', $anamnesis->embarazo_nutricional) }}</textarea>
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Estado emocional</label>
            <textarea name="embarazo_emocional" rows="3"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('embarazo_emocional', $anamnesis->embarazo_emocional) }}</textarea>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Parto (semanas cumplidas)</label>
                <input type="text" name="parto_semanas" 
                       value="{{ old('parto_semanas', $anamnesis->parto_semanas) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Peso</label>
                <input type="text" name="parto_peso" 
                       value="{{ old('parto_peso', $anamnesis->parto_peso) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Talla</label>
                <input type="text" name="parto_talla" 
                       value="{{ old('parto_talla', $anamnesis->parto_talla) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Apgar</label>
                <input type="text" name="parto_apgar" 
                       value="{{ old('parto_apgar', $anamnesis->parto_apgar) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Problemas durante el parto (cuáles)</label>
            <textarea name="parto_problemas" rows="3"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('parto_problemas', $anamnesis->parto_problemas) }}</textarea>
        </div>
    </div>
</div>

<!-- SECCIÓN 6: ANTECEDENTES POSTNATALES -->
<div class="border rounded p-6">
    <h3 class="text-lg font-bold mb-4 text-blue-700">6. ANTECEDENTES POSTNATALES</h3>
    
    <div class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700">Tratamientos posteriores al parto</label>
            <textarea name="postnatal_tratamientos" rows="3"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('postnatal_tratamientos', $anamnesis->postnatal_tratamientos) }}</textarea>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">Enfermedades importantes</label>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
                    <div class="flex items-center">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="postnatal_{{ $key }}" value="si"
                                   {{ old('postnatal_'.$key, $anamnesis->{'postnatal_'.$key}) == 'si' ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <span class="ml-2">{{ $label }}</span>
                        </label>
                    </div>
                @endforeach
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Operaciones y hospitalizaciones (motivo y tiempo)</label>
            <textarea name="postnatal_operaciones" rows="3"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('postnatal_operaciones', $anamnesis->postnatal_operaciones) }}</textarea>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Problemas de visión</label>
                <div class="mt-2 space-x-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="postnatal_problemas_vision" value="si"
                               {{ old('postnatal_problemas_vision', $anamnesis->postnatal_problemas_vision) == 'si' ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <span class="ml-2">Sí</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="postnatal_problemas_vision" value="no"
                               {{ old('postnatal_problemas_vision', $anamnesis->postnatal_problemas_vision) == 'no' ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <span class="ml-2">No</span>
                    </label>
                </div>
                
                <div id="vision-details" class="mt-4 {{ old('postnatal_problemas_vision', $anamnesis->postnatal_problemas_vision) == 'si' ? '' : 'hidden' }}">
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">¿Usa anteojos?</label>
                            <div class="mt-1 space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="postnatal_anteojos" value="si"
                                           {{ old('postnatal_anteojos', $anamnesis->postnatal_anteojos) == 'si' ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <span class="ml-2">Sí</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="postnatal_anteojos" value="no"
                                           {{ old('postnatal_anteojos', $anamnesis->postnatal_anteojos) == 'no' ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <span class="ml-2">No</span>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">¿Cuál?</label>
                            <input type="text" name="postnatal_tipo_anteojos"
                                   value="{{ old('postnatal_tipo_anteojos', $anamnesis->postnatal_tipo_anteojos) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Problemas de audición</label>
                <div class="mt-2 space-x-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="postnatal_problemas_audicion" value="si"
                               {{ old('postnatal_problemas_audicion', $anamnesis->postnatal_problemas_audicion) == 'si' ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <span class="ml-2">Sí</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="postnatal_problemas_audicion" value="no"
                               {{ old('postnatal_problemas_audicion', $anamnesis->postnatal_problemas_audicion) == 'no' ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <span class="ml-2">No</span>
                    </label>
                </div>
                
                <div id="audicion-details" class="mt-4 {{ old('postnatal_problemas_audicion', $anamnesis->postnatal_problemas_audicion) == 'si' ? '' : 'hidden' }}">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">¿Cuál?</label>
                        <input type="text" name="postnatal_tipo_audicion"
                               value="{{ old('postnatal_tipo_audicion', $anamnesis->postnatal_tipo_audicion) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SECCIÓN 7: DESARROLLO PSICOMOTOR -->
<div class="border rounded p-6">
    <h3 class="text-lg font-bold mb-4 text-blue-700">7. DESARROLLO PSICOMOTOR (¿A qué edad?)</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach([
            'controlo_cabeza' => 'Controló la cabeza',
            'se_sento' => 'Se sentó',
            'se_paro' => 'Se paró',
            'camino' => 'Caminó',
            'controlo_esfinter' => 'Controló esfínter',
            'durmiro_solo' => 'Durmió solo'
        ] as $key => $label)
            <div>
                <label class="block text-sm font-medium text-gray-700">{{ $label }}</label>
                <input type="text" name="{{ $key }}" 
                       value="{{ old($key, $anamnesis->$key) }}"
                       placeholder="Edad (ej: 3 meses)"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
        @endforeach
    </div>
</div>

<!-- SECCIÓN 8: DESARROLLO DEL LENGUAJE -->
<div class="border rounded p-6">
    <h3 class="text-lg font-bold mb-4 text-blue-700">8. DESARROLLO DEL LENGUAJE (¿A qué edad?)</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-700">Dijo primeras palabras</label>
            <input type="text" name="primeras_palabras" 
                   value="{{ old('primeras_palabras', $anamnesis->primeras_palabras) }}"
                   placeholder="Edad (ej: 1 año)"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Dijo oraciones</label>
            <input type="text" name="oraciones" 
                   value="{{ old('oraciones', $anamnesis->oraciones) }}"
                   placeholder="Edad"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Comprendió instrucciones</label>
            <input type="text" name="comprendio_instrucciones" 
                   value="{{ old('comprendio_instrucciones', $anamnesis->comprendio_instrucciones) }}"
                   placeholder="Edad"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
    </div>
</div>

<!-- SECCIÓN 9: EVALUACIONES ANTERIORES -->
<div class="border rounded p-6">
    <h3 class="text-lg font-bold mb-4 text-blue-700">9. EVALUACIONES ANTERIORES</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach([
            'neurologica' => 'Neurológica',
            'psicologica' => 'Psicológica',
            'psiquiatrica' => 'Psiquiátrica',
            'psicopedagogica' => 'Psicopedagógica'
        ] as $key => $label)
            <div class="border p-4 rounded">
                <label class="block text-sm font-medium text-gray-700 mb-3">{{ $label }}</label>
                
                <div class="mb-3">
                    <div class="space-x-4">
                        <label class="inline-flex items-center">
                            <input type="radio" name="eval_{{ $key }}" value="si"
                                   {{ old('eval_'.$key, $anamnesis->{'eval_'.$key}) == 'si' ? 'checked' : '' }}
                                   class="eval-radio rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <span class="ml-2">SI</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="eval_{{ $key }}" value="no"
                                   {{ old('eval_'.$key, $anamnesis->{'eval_'.$key}) == 'no' ? 'checked' : '' }}
                                   class="eval-radio rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <span class="ml-2">NO</span>
                        </label>
                    </div>
                </div>
                
                <div id="eval-{{ $key }}-fecha" class="{{ old('eval_'.$key, $anamnesis->{'eval_'.$key}) == 'si' ? '' : 'hidden' }}">
                    <label class="block text-sm font-medium text-gray-700">Fecha aproximada</label>
                    <input type="text" name="eval_{{ $key }}_fecha"
                           value="{{ old('eval_'.$key.'_fecha', $anamnesis->{'eval_'.$key.'_fecha'}) }}"
                           placeholder="Ej: 2022"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- SECCIÓN 10: HÁBITOS -->
<div class="border rounded p-6">
    <h3 class="text-lg font-bold mb-4 text-blue-700">10. HÁBITOS</h3>
    
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">¿Tiene problemas para dormir?</label>
                <div class="mt-2 space-x-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="problemas_dormir" value="si"
                               {{ old('problemas_dormir', $anamnesis->problemas_dormir) == 'si' ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <span class="ml-2">SI</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="problemas_dormir" value="no"
                               {{ old('problemas_dormir', $anamnesis->problemas_dormir) == 'no' ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <span class="ml-2">NO</span>
                    </label>
                </div>
                
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700">Horas de sueño</label>
                    <input type="text" name="horas_sueno"
                           value="{{ old('horas_sueno', $anamnesis->horas_sueno) }}"
                           placeholder="Ej: 8 horas"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">¿Posee hábitos de estudio?</label>
                <div class="mt-2 space-x-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="habitos_estudio" value="si"
                               {{ old('habitos_estudio', $anamnesis->habitos_estudio) == 'si' ? 'checked' : '' }}
                               class="habitos-estudio-radio rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <span class="ml-2">SI</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="habitos_estudio" value="no"
                               {{ old('habitos_estudio', $anamnesis->habitos_estudio) == 'no' ? 'checked' : '' }}
                               class="habitos-estudio-radio rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <span class="ml-2">NO</span>
                    </label>
                </div>
                
                <div id="habitos-details" class="mt-4 {{ old('habitos_estudio', $anamnesis->habitos_estudio) == 'si' ? '' : 'hidden' }}">
                    <label class="block text-sm font-medium text-gray-700">¿Cuáles?</label>
                    <textarea name="cuales_habitos" rows="3"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('cuales_habitos', $anamnesis->cuales_habitos) }}</textarea>
                </div>
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Actividades habituales e intereses</label>
            <textarea name="actividades_intereses" rows="4"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('actividades_intereses', $anamnesis->actividades_intereses) }}</textarea>
        </div>
    </div>
</div>

<!-- SECCIÓN 11: OTROS -->
<div class="border rounded p-6">
    <h3 class="text-lg font-bold mb-4 text-blue-700">11. OTROS</h3>
    
    <div class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700">Autoestima y tolerancia a la frustración</label>
            <textarea name="autoestima_tolerancia" rows="4"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('autoestima_tolerancia', $anamnesis->autoestima_tolerancia) }}</textarea>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Observaciones adicionales</label>
            <textarea name="observaciones" rows="4"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('observaciones', $anamnesis->observaciones) }}</textarea>
        </div>
    </div>
</div>

                    <!-- Botones -->
                    <div class="flex justify-between items-center pt-6 border-t">
                        <form action="{{ route('anamnesis.destroy', $anamnesis->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('¿Estás seguro de eliminar este cuestionario? Esta acción no se puede deshacer.')"
                                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                Eliminar Cuestionario
                            </button>
                        </form>
                        
                        <div class="flex space-x-4">
                            <a href="{{ route('anamnesis.show', $anamnesis->id) }}" 
                               class="px-4 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-50">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Guardar Cambios
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script>
    // Mostrar/ocultar detalles de visión
    document.querySelectorAll('input[name="postnatal_problemas_vision"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const visionDetails = document.getElementById('vision-details');
            if (this.value === 'si') {
                visionDetails.classList.remove('hidden');
            } else {
                visionDetails.classList.add('hidden');
            }
        });
    });

    // Mostrar/ocultar detalles de audición
    document.querySelectorAll('input[name="postnatal_problemas_audicion"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const audicionDetails = document.getElementById('audicion-details');
            if (this.value === 'si') {
                audicionDetails.classList.remove('hidden');
            } else {
                audicionDetails.classList.add('hidden');
            }
        });
    });

    // Mostrar/ocultar fechas de evaluaciones
    document.querySelectorAll('.eval-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            const name = this.name.replace('eval_', '');
            const fechaDiv = document.getElementById(`eval-${name}-fecha`);
            if (this.value === 'si') {
                fechaDiv.classList.remove('hidden');
            } else {
                fechaDiv.classList.add('hidden');
            }
        });
    });

    // Mostrar/ocultar detalles de hábitos de estudio
    document.querySelectorAll('.habitos-estudio-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            const habitosDetails = document.getElementById('habitos-details');
            if (this.value === 'si') {
                habitosDetails.classList.remove('hidden');
            } else {
                habitosDetails.classList.add('hidden');
            }
        });
    });

    // Inicializar estado de los campos condicionales al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        // Problemas de visión
        const visionSi = document.querySelector('input[name="postnatal_problemas_vision"][value="si"]');
        if (visionSi && visionSi.checked) {
            document.getElementById('vision-details').classList.remove('hidden');
        }

        // Problemas de audición
        const audicionSi = document.querySelector('input[name="postnatal_problemas_audicion"][value="si"]');
        if (audicionSi && audicionSi.checked) {
            document.getElementById('audicion-details').classList.remove('hidden');
        }

        // Hábitos de estudio
        const habitosSi = document.querySelector('input[name="habitos_estudio"][value="si"]');
        if (habitosSi && habitosSi.checked) {
            document.getElementById('habitos-details').classList.remove('hidden');
        }

        // Evaluaciones (ya se manejan con la clase hidden condicional)
    });
</script>
</x-app-layout>