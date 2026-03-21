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
                <!-- Header Responsive -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4 sm:mb-6">
                    <div>
                        <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800 dark:text-gray-100 transition-colors duration-300">
                            Cuestionario de Anamnesis
                        </h2>
                        <p class="text-gray-600 dark:text-gray-400 mt-1 text-sm sm:text-base transition-colors duration-300">
                            Alumno: {{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}
                        </p>
                    </div>
                    <a href="{{ route('psico.show', $alumno->id) }}" 
                       class="px-4 py-2 bg-gray-500 dark:bg-gray-700 text-white rounded-lg hover:bg-gray-600 dark:hover:bg-gray-600 
                              transition-colors duration-300 text-sm flex items-center w-full sm:w-auto justify-center"
                       onclick="return confirmCancel()">
                        <i class="fas fa-arrow-left mr-2"></i>Volver al alumno
                    </a>
                </div>

                <form method="POST" action="{{ route('anamnesis.store', $alumno->id) }}" 
                      id="anamnesis-form" 
                      class="space-y-4 sm:space-y-6 md:space-y-8"
                      onsubmit="return validateForm()">
                    @csrf

                    <!-- SECCIÓN 1: IDENTIFICACIÓN -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-base sm:text-lg font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 transition-colors duration-300">
                            1. IDENTIFICACIÓN DEL ALUMNO
                        </h3>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Fecha del cuestionario <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="fecha_cuestionario" 
                                       value="{{ old('fecha_cuestionario', date('Y-m-d')) }}"
                                       required
                                       class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                              focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                              bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                @error('fecha_cuestionario')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Nombre</label>
                                <input type="text" value="{{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}"
                                       readonly class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 
                                              bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-gray-300 p-2 sm:p-3 text-sm">
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Fecha de nacimiento</label>
                                <input type="text" value="{{ $alumno->fecha_nacimiento->format('d/m/Y') }}"
                                       readonly class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 
                                              bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-gray-300 p-2 sm:p-3 text-sm">
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Edad</label>
                                <input type="text" value="{{ $edad }} años"
                                       readonly class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 
                                              bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-gray-300 p-2 sm:p-3 text-sm">
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Curso actual <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="curso_actual" 
                                       value="{{ old('curso_actual') }}"
                                       required
                                       class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                              focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                              bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                @error('curso_actual')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Repitencia <span class="text-red-500">*</span>
                                </label>
                                <div class="mt-2 space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="repitencia" value="si" 
                                               class="required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                      shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Sí</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="repitencia" value="no" checked
                                               class="required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                      shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">No</span>
                                    </label>
                                </div>
                                @error('repitencia')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Curso repetido</label>
                                <input type="text" name="repitencia_curso" 
                                       value="{{ old('repitencia_curso') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                              focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                              bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                @error('repitencia_curso')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">Año de repitencia</label>
                                <input type="text" name="repitencia_anio" 
                                       value="{{ old('repitencia_anio') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                              focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                              bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                @error('repitencia_anio')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: ANTECEDENTES FAMILIARES -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-base sm:text-lg font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 transition-colors duration-300">
                            2. ANTECEDENTES FAMILIARES
                        </h3>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                            <div class="space-y-3 sm:space-y-4">
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Número de hijos <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" name="numero_hijos" min="1"
                                           value="{{ old('numero_hijos') }}"
                                           required
                                           class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                  focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                    @error('numero_hijos')
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Lugar que ocupa el alumno <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="lugar_ocupado" 
                                           value="{{ old('lugar_ocupado') }}"
                                           required
                                           class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                  focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                    @error('lugar_ocupado')
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Personas con quien vive el alumno <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="personas_vive" rows="3"
                                              required
                                              class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                     focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                     bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('personas_vive') }}</textarea>
                                    @error('personas_vive')
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Persona responsable del alumno <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="persona_responsable" 
                                           value="{{ old('persona_responsable') }}"
                                           required
                                           class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                  focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                    @error('persona_responsable')
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="space-y-4 sm:space-y-6">
                                <div class="border border-gray-200 dark:border-gray-700 p-3 sm:p-4 rounded-lg">
                                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-2 sm:mb-3 text-sm sm:text-base">
                                        Antecedentes del padre <span class="text-red-500">*</span>
                                    </h4>
                                    <div class="space-y-2 sm:space-y-3">
                                        <input type="text" name="padre_nombre" placeholder="Nombre"
                                               value="{{ old('padre_nombre') }}"
                                               required
                                               class="required-field block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                      focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                        <input type="number" name="padre_edad" placeholder="Edad"
                                               value="{{ old('padre_edad') }}"
                                               required
                                               class="required-field block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                      focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                        <input type="text" name="padre_escolaridad" placeholder="Escolaridad"
                                               value="{{ old('padre_escolaridad') }}"
                                               required
                                               class="required-field block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                      focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                        <input type="text" name="padre_ocupacion" placeholder="Ocupación"
                                               value="{{ old('padre_ocupacion') }}"
                                               required
                                               class="required-field block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                      focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                    </div>
                                </div>
                                
                                <div class="border border-gray-200 dark:border-gray-700 p-3 sm:p-4 rounded-lg">
                                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-2 sm:mb-3 text-sm sm:text-base">
                                        Antecedentes de la madre <span class="text-red-500">*</span>
                                    </h4>
                                    <div class="space-y-2 sm:space-y-3">
                                        <input type="text" name="madre_nombre" placeholder="Nombre"
                                               value="{{ old('madre_nombre') }}"
                                               required
                                               class="required-field block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                      focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                        <input type="number" name="madre_edad" placeholder="Edad"
                                               value="{{ old('madre_edad') }}"
                                               required
                                               class="required-field block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                      focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                        <input type="text" name="madre_escolaridad" placeholder="Escolaridad"
                                               value="{{ old('madre_escolaridad') }}"
                                               required
                                               class="required-field block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                      focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                        <input type="text" name="madre_ocupacion" placeholder="Ocupación"
                                               value="{{ old('madre_ocupacion') }}"
                                               required
                                               class="required-field block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                      focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: RELACIONES FAMILIARES -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-base sm:text-lg font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 transition-colors duration-300">
                            3. RELACIONES FAMILIARES
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mb-3 sm:mb-4 transition-colors duration-300">
                            Valore la relación del alumno: <span class="text-red-500">*</span>
                        </p>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6">
                            @foreach(['madre' => 'Con la madre', 'padre' => 'Con el padre', 'hermanos' => 'Con los hermanos', 'otros' => 'Con otros familiares'] as $key => $label)
                                <div class="border border-gray-200 dark:border-gray-700 p-3 sm:p-4 rounded-lg required-radio-group">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        {{ $label }} <span class="text-red-500">*</span>
                                    </label>
                                    <div class="space-y-1 sm:space-y-2" data-radio-group="relacion_{{ $key }}">
                                        @foreach(['excelente' => 'EXCELENTE', 'buena' => 'BUENA', 'regular' => 'REGULAR', 'mala' => 'MALA'] as $value => $text)
                                            <label class="flex items-center">
                                                <input type="radio" name="relacion_{{ $key }}" value="{{ $value }}"
                                                       class="required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                              shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                                <span class="ml-2 text-xs sm:text-sm text-gray-700 dark:text-gray-300">{{ $text }}</span>
                                            </label>
                                        @endforeach
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 hidden" 
                                           id="error-relacion-{{ $key }}">Este campo es obligatorio</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- SECCIÓN 4: ANTECEDENTES ESCOLARES -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-base sm:text-lg font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 transition-colors duration-300">
                            4. ANTECEDENTES ESCOLARES
                        </h3>
                        
                        <div class="space-y-4 sm:space-y-6">
                            @foreach([
                                'sala_cuna' => ['label' => 'Sala cuna y/o Jardín Infantil', 'edad' => 'edad_ingreso_sala'],
                                'prebasica' => ['label' => 'Prebásica', 'edad' => 'edad_ingreso_prebasica'],
                                'basica' => ['label' => 'Educación Básica', 'edad' => 'edad_ingreso_basica']
                            ] as $field => $data)
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 sm:gap-4">
                                    <div class="space-y-1 sm:space-y-2">
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                            {{ $data['label'] }} <span class="text-red-500">*</span>
                                        </label>
                                        <textarea name="{{ $field }}" rows="2"
                                                  required
                                                  class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                         focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                         bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old($field) }}</textarea>
                                        @error($field)
                                            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="space-y-1 sm:space-y-2">
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                            Edad ingreso y permanencia <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="{{ $data['edad'] }}"
                                               value="{{ old($data['edad']) }}"
                                               required
                                               class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                      focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                        @error($data['edad'])
                                            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Cambios de colegio (fecha, motivos y adaptación) <span class="text-red-500">*</span>
                                </label>
                                <textarea name="cambios_colegio" rows="3"
                                          required
                                          class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                 focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('cambios_colegio') }}</textarea>
                                @error('cambios_colegio')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Antecedentes del colegio anterior <span class="text-red-500">*</span>
                                </label>
                                <textarea name="colegio_anterior" rows="3"
                                          required
                                          class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                 focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('colegio_anterior') }}</textarea>
                                @error('colegio_anterior')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 5: ANTECEDENTES PRENATALES -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-base sm:text-lg font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 transition-colors duration-300">
                            5. ANTECEDENTES PRENATALES (período de embarazo)
                        </h3>
                        
                        <div class="space-y-4 sm:space-y-6">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Enfermedades de la madre <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="embarazo_enfermedades" rows="3"
                                              required
                                              class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                     focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                     bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('embarazo_enfermedades') }}</textarea>
                                    @error('embarazo_enfermedades')
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Medicamentos (cuáles) <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="embarazo_medicamentos" rows="3"
                                              required
                                              class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                     focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                     bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('embarazo_medicamentos') }}</textarea>
                                    @error('embarazo_medicamentos')
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Síntomas de pérdida (mes) <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="embarazo_perdida" 
                                           value="{{ old('embarazo_perdida') }}"
                                           required
                                           class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                  focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                    @error('embarazo_perdida')
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Estado nutricional <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="embarazo_nutricional" rows="2"
                                              required
                                              class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                     focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                     bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('embarazo_nutricional') }}</textarea>
                                    @error('embarazo_nutricional')
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Estado emocional <span class="text-red-500">*</span>
                                </label>
                                <textarea name="embarazo_emocional" rows="3"
                                          required
                                          class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                 focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('embarazo_emocional') }}</textarea>
                                @error('embarazo_emocional')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6">
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Parto (semanas cumplidas) <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="parto_semanas" 
                                           value="{{ old('parto_semanas') }}"
                                           required
                                           class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                  focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                    @error('parto_semanas')
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Peso <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="parto_peso" 
                                           value="{{ old('parto_peso') }}"
                                           required
                                           class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                  focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                    @error('parto_peso')
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Talla <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="parto_talla" 
                                           value="{{ old('parto_talla') }}"
                                           required
                                           class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                  focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                    @error('parto_talla')
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Apgar <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="parto_apgar" 
                                           value="{{ old('parto_apgar') }}"
                                           required
                                           class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                  focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                    @error('parto_apgar')
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Problemas durante el parto (cuáles) <span class="text-red-500">*</span>
                                </label>
                                <textarea name="parto_problemas" rows="3"
                                          required
                                          class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                 focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('parto_problemas') }}</textarea>
                                @error('parto_problemas')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 6: ANTECEDENTES POSTNATALES -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-base sm:text-lg font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 transition-colors duration-300">
                            6. ANTECEDENTES POSTNATALES
                        </h3>
                        
                        <div class="space-y-4 sm:space-y-6">
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Tratamientos posteriores al parto <span class="text-red-500">*</span>
                                </label>
                                <textarea name="postnatal_tratamientos" rows="3"
                                          required
                                          class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                 focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('postnatal_tratamientos') }}</textarea>
                                @error('postnatal_tratamientos')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 sm:mb-3 transition-colors duration-300">
                                    Enfermedades importantes
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                                    @foreach([
                                        'encefalitis' => 'Encefalitis',
                                        'meningitis' => 'Meningitis',
                                        'poliomielitis' => 'Poliomielitis',
                                        'tuberculosis' => 'Tuberculosis',
                                        'hepatitis' => 'Hepatitis',
                                        'perdida_conciencia' => 'Pérdida de conciencia'
                                    ] as $key => $label)
                                        <div class="flex items-center">
                                            <label class="inline-flex items-center">
                                                <input type="checkbox" name="postnatal_{{ $key }}" value="si"
                                                       class="rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                              shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                                <span class="ml-2 text-xs sm:text-sm text-gray-700 dark:text-gray-300">{{ $label }}</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Operaciones y hospitalizaciones (motivo y tiempo) <span class="text-red-500">*</span>
                                </label>
                                <textarea name="postnatal_operaciones" rows="3"
                                          required
                                          class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                 focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('postnatal_operaciones') }}</textarea>
                                @error('postnatal_operaciones')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Problemas de visión <span class="text-red-500">*</span>
                                    </label>
                                    <div class="mt-2 space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="postnatal_problemas_vision" value="si"
                                                   class="required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                          shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Sí</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="postnatal_problemas_vision" value="no" checked
                                                   class="required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                          shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">No</span>
                                        </label>
                                    </div>
                                    
                                    <div id="vision-details" class="mt-4 hidden">
                                        <div class="space-y-3">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                                    ¿Usa anteojos? <span class="text-red-500">*</span>
                                                </label>
                                                <div class="mt-1 space-x-4">
                                                    <label class="inline-flex items-center">
                                                        <input type="radio" name="postnatal_anteojos" value="si"
                                                               class="required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                                      shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Sí</span>
                                                    </label>
                                                    <label class="inline-flex items-center">
                                                        <input type="radio" name="postnatal_anteojos" value="no" checked
                                                               class="required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                                      shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">No</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="space-y-1 sm:space-y-2">
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">¿Cuál?</label>
                                                <input type="text" name="postnatal_tipo_anteojos"
                                                       value="{{ old('postnatal_tipo_anteojos') }}"
                                                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                              focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                              bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        Problemas de audición <span class="text-red-500">*</span>
                                    </label>
                                    <div class="mt-2 space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="postnatal_problemas_audicion" value="si"
                                                   class="required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                          shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Sí</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="postnatal_problemas_audicion" value="no" checked
                                                   class="required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                          shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">No</span>
                                        </label>
                                    </div>
                                    
                                    <div id="audicion-details" class="mt-4 hidden">
                                        <div class="space-y-1 sm:space-y-2">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">¿Cuál?</label>
                                            <input type="text" name="postnatal_tipo_audicion"
                                                   value="{{ old('postnatal_tipo_audicion') }}"
                                                   class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                          focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                          bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 7: DESARROLLO PSICOMOTOR -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-base sm:text-lg font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 transition-colors duration-300">
                            7. DESARROLLO PSICOMOTOR (¿A qué edad?)
                        </h3>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 md:gap-6">
                            @foreach([
                                'controlo_cabeza' => 'Controló la cabeza',
                                'se_sento' => 'Se sentó',
                                'se_paro' => 'Se paró',
                                'camino' => 'Caminó',
                                'controlo_esfinter' => 'Controló esfínter',
                                'durmiro_solo' => 'Durmió solo'
                            ] as $key => $label)
                                <div class="space-y-1 sm:space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        {{ $label }} <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="{{ $key }}" 
                                           value="{{ old($key) }}"
                                           placeholder="Edad (ej: 3 meses)"
                                           required
                                           class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                  focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                    @error($key)
                                        <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- SECCIÓN 8: DESARROLLO DEL LENGUAJE -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-base sm:text-lg font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 transition-colors duration-300">
                            8. DESARROLLO DEL LENGUAJE (¿A qué edad?)
                        </h3>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 md:gap-6">
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Dijo primeras palabras <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="primeras_palabras" 
                                       value="{{ old('primeras_palabras') }}"
                                       placeholder="Edad (ej: 1 año)"
                                       required
                                       class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                              focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                              bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                @error('primeras_palabras')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Dijo oraciones <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="oraciones" 
                                       value="{{ old('oraciones') }}"
                                       placeholder="Edad"
                                       required
                                       class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                              focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                              bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                @error('oraciones')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Comprendió instrucciones <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="comprendio_instrucciones" 
                                       value="{{ old('comprendio_instrucciones') }}"
                                       placeholder="Edad"
                                       required
                                       class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                              focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                              bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                @error('comprendio_instrucciones')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 9: EVALUACIONES ANTERIORES -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-base sm:text-lg font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 transition-colors duration-300">
                            9. EVALUACIONES ANTERIORES
                        </h3>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6">
                            @foreach([
                                'neurologica' => 'Neurológica',
                                'psicologica' => 'Psicológica',
                                'psiquiatrica' => 'Psiquiátrica',
                                'psicopedagogica' => 'Psicopedagógica'
                            ] as $key => $label)
                                <div class="border border-gray-200 dark:border-gray-700 p-3 sm:p-4 rounded-lg">
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 sm:mb-3">
                                        {{ $label }} <span class="text-red-500">*</span>
                                    </label>
                                    
                                    <div class="mb-3">
                                        <div class="space-x-4">
                                            <label class="inline-flex items-center">
                                                <input type="radio" name="eval_{{ $key }}" value="si"
                                                       class="eval-radio required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                              shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">SI</span>
                                            </label>
                                            <label class="inline-flex items-center">
                                                <input type="radio" name="eval_{{ $key }}" value="no" checked
                                                       class="eval-radio required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                              shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">NO</span>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div id="eval-{{ $key }}-fecha" class="hidden">
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                            Fecha aproximada <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="eval_{{ $key }}_fecha"
                                               value="{{ old('eval_' . $key . '_fecha') }}"
                                               placeholder="Ej: 2022"
                                               class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                      focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- SECCIÓN 10: HÁBITOS -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-base sm:text-lg font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 transition-colors duration-300">
                            10. HÁBITOS
                        </h3>
                        
                        <div class="space-y-4 sm:space-y-6">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        ¿Tiene problemas para dormir? <span class="text-red-500">*</span>
                                    </label>
                                    <div class="mt-2 space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="problemas_dormir" value="si"
                                                   class="required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                          shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">SI</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="problemas_dormir" value="no" checked
                                                   class="required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                          shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">NO</span>
                                        </label>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                            Horas de sueño <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="horas_sueno"
                                               value="{{ old('horas_sueno') }}"
                                               placeholder="Ej: 8 horas"
                                               required
                                               class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                      focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm
                                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">
                                        @error('horas_sueno')
                                            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                        ¿Posee hábitos de estudio? <span class="text-red-500">*</span>
                                    </label>
                                    <div class="mt-2 space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="habitos_estudio" value="si"
                                                   class="habitos-estudio-radio required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                          shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">SI</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="habitos_estudio" value="no" checked
                                                   class="habitos-estudio-radio required-radio rounded border-gray-300 dark:border-gray-600 text-blue-600 dark:text-blue-400 
                                                          shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">NO</span>
                                        </label>
                                    </div>
                                    
                                    <div id="habitos-details" class="mt-4 hidden">
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                            ¿Cuáles? <span class="text-red-500">*</span>
                                        </label>
                                        <textarea name="cuales_habitos" rows="3"
                                                  required
                                                  class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                         focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                         bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('cuales_habitos') }}</textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Actividades habituales e intereses <span class="text-red-500">*</span>
                                </label>
                                <textarea name="actividades_intereses" rows="4"
                                          required
                                          class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                 focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('actividades_intereses') }}</textarea>
                                @error('actividades_intereses')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 11: OTROS -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 sm:p-6 transition-colors duration-300">
                        <h3 class="text-base sm:text-lg font-bold mb-3 sm:mb-4 text-blue-700 dark:text-blue-400 transition-colors duration-300">
                            11. OTROS
                        </h3>
                        
                        <div class="space-y-4 sm:space-y-6">
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Autoestima y tolerancia a la frustración <span class="text-red-500">*</span>
                                </label>
                                <textarea name="autoestima_tolerancia" rows="4"
                                          required
                                          class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                 focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('autoestima_tolerancia') }}</textarea>
                                @error('autoestima_tolerancia')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="space-y-1 sm:space-y-2">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
                                    Observaciones adicionales <span class="text-red-500">*</span>
                                </label>
                                <textarea name="observaciones" rows="4"
                                          required
                                          class="required-field mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm 
                                                 focus:border-blue-500 focus:ring-blue-500 transition-colors duration-300 text-sm resize-vertical
                                                 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-2 sm:p-3">{{ old('observaciones') }}</textarea>
                                @error('observaciones')
                                    <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Botón de envío -->
                    <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-4 pt-4 sm:pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('psico.show', $alumno->id) }}" 
                           class="cancel-btn px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-300 
                                  hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300 text-sm text-center"
                           onclick="return confirmCancel()">
                            Cancelar
                        </a>
                        <button type="submit" 
                                class="px-4 py-2 bg-green-600 dark:bg-green-700 text-white rounded-md 
                                       hover:bg-green-700 dark:hover:bg-green-600 transition-colors duration-300 text-sm font-medium flex items-center justify-center"
                                onclick="return confirmSave()">
                            <i class="fas fa-save mr-2"></i>Guardar Cuestionario
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <!-- Agregar Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Modal de confirmación CENTRADO -->
    <div id="confirmation-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center">
        <div class="relative mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800 transform transition-all duration-300 scale-95 opacity-0 modal-content">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-100 dark:bg-yellow-900 mb-4">
                    <i class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-300 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold leading-6 text-gray-900 dark:text-gray-100 mb-3 text-center" id="modal-title"></h3>
                <div class="mt-2 px-4 py-3">
                    <p class="text-base text-gray-600 dark:text-gray-300 text-center leading-relaxed" id="modal-message"></p>
                </div>
                <div class="flex justify-center space-x-4 mt-6">
                    <button type="button" 
                            class="px-6 py-3 text-base bg-gray-300 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-400 dark:hover:bg-gray-600 rounded-md transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-opacity-50"
                            id="modal-cancel">
                        No, volver
                    </button>
                    <button type="button" 
                            class="px-6 py-3 text-base bg-blue-600 dark:bg-blue-700 text-white hover:bg-blue-700 dark:hover:bg-blue-600 rounded-md transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50"
                            id="modal-confirm">
                        Sí, continuar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Variables para manejar el estado del formulario
        let isFormValidating = false;
        let pendingAction = null;
        let requiredFields = [
            // Sección 1
            'fecha_cuestionario',
            'curso_actual',
            'repitencia',
            // Sección 2
            'numero_hijos',
            'lugar_ocupado',
            'personas_vive',
            'persona_responsable',
            'padre_nombre',
            'padre_edad',
            'padre_escolaridad',
            'padre_ocupacion',
            'madre_nombre',
            'madre_edad',
            'madre_escolaridad',
            'madre_ocupacion',
            // Sección 3 (manejo especial para radios)
            // Sección 4
            'sala_cuna',
            'edad_ingreso_sala',
            'prebasica',
            'edad_ingreso_prebasica',
            'basica',
            'edad_ingreso_basica',
            'cambios_colegio',
            'colegio_anterior',
            // Sección 5
            'embarazo_enfermedades',
            'embarazo_medicamentos',
            'embarazo_perdida',
            'embarazo_nutricional',
            'embarazo_emocional',
            'parto_semanas',
            'parto_peso',
            'parto_talla',
            'parto_apgar',
            'parto_problemas',
            // Sección 6
            'postnatal_tratamientos',
            'postnatal_operaciones',
            'postnatal_problemas_vision',
            'postnatal_problemas_audicion',
            // Sección 7
            'controlo_cabeza',
            'se_sento',
            'se_paro',
            'camino',
            'controlo_esfinter',
            'durmiro_solo',
            // Sección 8
            'primeras_palabras',
            'oraciones',
            'comprendio_instrucciones',
            // Sección 9
            'eval_neurologica',
            'eval_psicologica',
            'eval_psiquiatrica',
            'eval_psicopedagogica',
            // Sección 10
            'problemas_dormir',
            'horas_sueno',
            'habitos_estudio',
            'actividades_intereses',
            // Sección 11
            'autoestima_tolerancia',
            'observaciones'
        ];

        // Campos de radio que son obligatorios
        let requiredRadioGroups = [
            'relacion_madre',
            'relacion_padre',
            'relacion_hermanos',
            'relacion_otros'
        ];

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
            
            // Inicializar scripts de campos condicionales
            initConditionalFields();
            
            // Inicializar modal
            initModal();
            
            // Marcar campos obligatorios
            markRequiredFields();
            
            // Agregar evento para cerrar modal con ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    const modal = document.getElementById('confirmation-modal');
                    if (!modal.classList.contains('hidden')) {
                        modal.classList.add('hidden');
                        pendingAction = null;
                    }
                }
            });
        });

        function markRequiredFields() {
            // Agregar asterisco a los labels de campos obligatorios
            document.querySelectorAll('.required-field').forEach(field => {
                const label = field.closest('.space-y-1, .space-y-2')?.querySelector('label');
                if (label && !label.innerHTML.includes('*')) {
                    label.innerHTML += ' <span class="text-red-500">*</span>';
                }
            });
            
            // Agregar asterisco a grupos de radio obligatorios
            document.querySelectorAll('.required-radio-group').forEach(group => {
                const label = group.querySelector('label');
                if (label && !label.innerHTML.includes('*')) {
                    label.innerHTML += ' <span class="text-red-500">*</span>';
                }
            });
            
            // Agregar asterisco a otros campos de radio obligatorios
            document.querySelectorAll('.required-radio').forEach(radio => {
                const label = radio.closest('.space-y-1, .space-y-2, .space-y-3, .space-y-4')?.querySelector('label');
                if (label && !label.innerHTML.includes('*')) {
                    label.innerHTML += ' <span class="text-red-500">*</span>';
                }
            });
        }

        function initModal() {
            const modal = document.getElementById('confirmation-modal');
            const modalContent = modal.querySelector('.modal-content');
            const cancelBtn = document.getElementById('modal-cancel');
            const confirmBtn = document.getElementById('modal-confirm');
            
            cancelBtn.addEventListener('click', function() {
                hideModal(modal, modalContent);
                pendingAction = null;
            });
            
            confirmBtn.addEventListener('click', function() {
                hideModal(modal, modalContent);
                if (pendingAction === 'save') {
                    // Validar formulario antes de enviar
                    if (validateForm()) {
                        document.getElementById('anamnesis-form').submit();
                    }
                } else if (pendingAction === 'cancel') {
                    window.location.href = "{{ route('psico.show', $alumno->id) }}";
                }
                pendingAction = null;
            });
            
            // Cerrar modal al hacer clic fuera
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    hideModal(modal, modalContent);
                    pendingAction = null;
                }
            });
            
            // Agregar animación de entrada
            function showModal(modal, content) {
                modal.classList.remove('hidden');
                setTimeout(() => {
                    content.classList.remove('scale-95', 'opacity-0');
                    content.classList.add('scale-100', 'opacity-100');
                }, 10);
            }
            
            function hideModal(modal, content) {
                content.classList.remove('scale-100', 'opacity-100');
                content.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 300);
            }
            
            // Guardar funciones globalmente
            window.showModal = showModal;
            window.hideModal = hideModal;
        }

        function showConfirmation(title, message, action) {
            const modal = document.getElementById('confirmation-modal');
            const modalContent = modal.querySelector('.modal-content');
            const modalTitle = document.getElementById('modal-title');
            const modalMessage = document.getElementById('modal-message');
            
            modalTitle.textContent = title;
            modalMessage.textContent = message;
            pendingAction = action;
            
            // Establecer foco en el botón de cancelar para mejor accesibilidad
            setTimeout(() => {
                document.getElementById('modal-cancel').focus();
            }, 100);
            
            window.showModal(modal, modalContent);
            
            return false; // Prevenir acción por defecto
        }

        function confirmSave() {
            return showConfirmation(
                '¿Guardar cuestionario?',
                '¿Estás seguro de que deseas guardar el cuestionario de anamnesis?',
                'save'
            );
        }

        function confirmCancel() {
            return showConfirmation(
                '¿Cancelar cambios?',
                '¿Estás seguro de que deseas salir sin guardar los cambios?',
                'cancel'
            );
        }

        function validateForm() {
            if (isFormValidating) return true;
            
            isFormValidating = true;
            let isValid = true;
            let firstInvalidField = null;
            
            // Limpiar errores previos
            document.querySelectorAll('.field-error').forEach(el => el.remove());
            document.querySelectorAll('.border-red-500').forEach(el => {
                el.classList.remove('border-red-500');
                el.classList.add('border-gray-300', 'dark:border-gray-600');
            });
            
            // Ocultar mensaje global de error si existe
            const globalError = document.getElementById('global-validation-error');
            if (globalError) {
                globalError.classList.add('hidden');
            }
            
            // Validar campos de texto obligatorios
            requiredFields.forEach(fieldName => {
                const field = document.querySelector(`[name="${fieldName}"]`);
                if (field && field.type !== 'radio' && field.type !== 'checkbox') {
                    if (!field.value.trim()) {
                        markFieldAsInvalid(field, 'Este campo es obligatorio');
                        isValid = false;
                        if (!firstInvalidField) {
                            firstInvalidField = field;
                        }
                    }
                }
            });
            
            // Validar grupos de radio obligatorios
            requiredRadioGroups.forEach(groupName => {
                const radioGroup = document.querySelectorAll(`input[name="${groupName}"]`);
                const isChecked = Array.from(radioGroup).some(radio => radio.checked);
                
                if (!isChecked) {
                    const container = radioGroup[0]?.closest('.space-y-1, .space-y-2');
                    if (container) {
                        // Marcar como inválido
                        container.classList.add('border-red-500');
                        container.classList.remove('border-gray-300', 'dark:border-gray-600');
                        
                        // Mostrar mensaje de error
                        const errorId = `error-${groupName}`;
                        let errorElement = document.getElementById(errorId);
                        if (!errorElement) {
                            errorElement = document.createElement('p');
                            errorElement.id = errorId;
                            errorElement.className = 'text-red-500 dark:text-red-400 text-xs mt-1 field-error';
                            errorElement.textContent = 'Este campo es obligatorio';
                            container.appendChild(errorElement);
                        } else {
                            errorElement.classList.remove('hidden');
                        }
                        
                        isValid = false;
                        if (!firstInvalidField) {
                            firstInvalidField = radioGroup[0];
                        }
                    }
                }
            });
            
            // Validar otros campos de radio obligatorios
            const otherRadioGroups = ['repitencia', 'postnatal_problemas_vision', 'postnatal_problemas_audicion', 
                                     'problemas_dormir', 'habitos_estudio', 'eval_neurologica', 'eval_psicologica',
                                     'eval_psiquiatrica', 'eval_psicopedagogica'];
            
            otherRadioGroups.forEach(groupName => {
                const radioGroup = document.querySelectorAll(`input[name="${groupName}"]`);
                const isChecked = Array.from(radioGroup).some(radio => radio.checked);
                
                if (!isChecked) {
                    const container = radioGroup[0]?.closest('.space-y-1, .space-y-2, .space-y-3, .space-y-4');
                    if (container) {
                        container.classList.add('border-red-500');
                        container.classList.remove('border-gray-300', 'dark:border-gray-600');
                        
                        isValid = false;
                        if (!firstInvalidField) {
                            firstInvalidField = radioGroup[0];
                        }
                    }
                }
            });
            
            // Validar campos condicionales
            const visionChecked = document.querySelector('input[name="postnatal_problemas_vision"]:checked');
            if (visionChecked && visionChecked.value === 'si') {
                const anteojosChecked = document.querySelector('input[name="postnatal_anteojos"]:checked');
                if (!anteojosChecked) {
                    const container = document.querySelector('input[name="postnatal_anteojos"]')?.closest('.space-y-3');
                    if (container) {
                        container.classList.add('border-red-500');
                        container.classList.remove('border-gray-300', 'dark:border-gray-600');
                        isValid = false;
                        if (!firstInvalidField) {
                            firstInvalidField = document.querySelector('input[name="postnatal_anteojos"]');
                        }
                    }
                }
            }
            
            // Validar campos de evaluación cuando se selecciona "Sí"
            ['neurologica', 'psicologica', 'psiquiatrica', 'psicopedagogica'].forEach(key => {
                const evalRadio = document.querySelector(`input[name="eval_${key}"]:checked`);
                if (evalRadio && evalRadio.value === 'si') {
                    const fechaField = document.querySelector(`input[name="eval_${key}_fecha"]`);
                    if (fechaField && !fechaField.value.trim()) {
                        markFieldAsInvalid(fechaField, 'Por favor ingresa la fecha aproximada');
                        isValid = false;
                        if (!firstInvalidField) {
                            firstInvalidField = fechaField;
                        }
                    }
                }
            });
            
            // Validar hábitos de estudio cuando se selecciona "Sí"
            const habitosRadio = document.querySelector('input[name="habitos_estudio"]:checked');
            if (habitosRadio && habitosRadio.value === 'si') {
                const cualesHabitos = document.querySelector('textarea[name="cuales_habitos"]');
                if (cualesHabitos && !cualesHabitos.value.trim()) {
                    markFieldAsInvalid(cualesHabitos, 'Por favor describe los hábitos de estudio');
                    isValid = false;
                    if (!firstInvalidField) {
                        firstInvalidField = cualesHabitos;
                    }
                }
            }
            
            if (!isValid) {
                // Mostrar mensaje general de error
                showValidationError();
                // Desplazar al primer error
                if (firstInvalidField) {
                    setTimeout(() => {
                        firstInvalidField.scrollIntoView({ 
                            behavior: 'smooth', 
                            block: 'center',
                            inline: 'nearest'
                        });
                        // Agregar focus al campo si es un input
                        if (firstInvalidField.tagName === 'INPUT' || firstInvalidField.tagName === 'TEXTAREA') {
                            firstInvalidField.focus();
                        }
                    }, 100);
                }
            }
            
            isFormValidating = false;
            return isValid;
        }

        function markFieldAsInvalid(field, message) {
            // Marcar borde rojo
            field.classList.add('border-red-500');
            field.classList.remove('border-gray-300', 'dark:border-gray-600');
            
            // Agregar mensaje de error
            let errorElement = field.nextElementSibling;
            if (!errorElement || !errorElement.classList.contains('field-error')) {
                errorElement = document.createElement('p');
                errorElement.className = 'text-red-500 dark:text-red-400 text-xs mt-1 field-error';
                field.parentNode.insertBefore(errorElement, field.nextSibling);
            }
            errorElement.textContent = message;
        }

        function showValidationError() {
            // Crear o mostrar mensaje global de error
            let globalError = document.getElementById('global-validation-error');
            if (!globalError) {
                globalError = document.createElement('div');
                globalError.id = 'global-validation-error';
                globalError.className = 'mb-4 p-4 bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-300 rounded-lg';
                globalError.innerHTML = `
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
                        <div>
                            <strong class="font-bold text-lg">Error de validación</strong>
                            <p class="text-sm mt-1">Por favor, complete todos los campos obligatorios marcados con <span class="text-red-500 font-bold">*</span></p>
                            <p class="text-xs mt-2">Revise los campos en rojo y complete la información requerida.</p>
                        </div>
                    </div>
                `;
                const form = document.getElementById('anamnesis-form');
                const firstSection = form.querySelector('.border');
                if (firstSection) {
                    form.insertBefore(globalError, firstSection);
                } else {
                    form.insertBefore(globalError, form.firstChild);
                }
            } else {
                globalError.classList.remove('hidden');
            }
            
            // Desplazar al mensaje de error
            setTimeout(() => {
                globalError.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start'
                });
            }, 100);
            
            // Ocultar después de 8 segundos
            setTimeout(() => {
                if (globalError && !globalError.classList.contains('hidden')) {
                    globalError.classList.add('hidden');
                }
            }, 10000);
        }

        // Limpiar errores al cambiar campos
        document.addEventListener('input', function(e) {
            if (e.target.matches('.required-field, .required-radio')) {
                // Limpiar error del campo
                e.target.classList.remove('border-red-500');
                e.target.classList.add('border-gray-300', 'dark:border-gray-600');
                
                // Eliminar mensaje de error
                const errorElement = e.target.nextElementSibling;
                if (errorElement && errorElement.classList.contains('field-error')) {
                    errorElement.remove();
                }
                
                // Para radios, limpiar error del grupo
                if (e.target.type === 'radio') {
                    const groupName = e.target.name;
                    const errorElement = document.getElementById(`error-${groupName}`);
                    if (errorElement) {
                        errorElement.classList.add('hidden');
                    }
                    const container = e.target.closest('.space-y-1, .space-y-2, .space-y-3, .space-y-4');
                    if (container) {
                        container.classList.remove('border-red-500');
                        container.classList.add('border-gray-300', 'dark:border-gray-600');
                    }
                }
            }
        });

        // También limpiar errores al cambiar checkboxes y textareas
        document.addEventListener('change', function(e) {
            if (e.target.matches('.required-field, .required-radio, .eval-radio, .habitos-estudio-radio')) {
                // Limpiar error del campo
                e.target.classList.remove('border-red-500');
                e.target.classList.add('border-gray-300', 'dark:border-gray-600');
                
                // Eliminar mensaje de error si existe
                const errorElement = e.target.nextElementSibling;
                if (errorElement && errorElement.classList.contains('field-error')) {
                    errorElement.remove();
                }
            }
        });

        function initConditionalFields() {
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

            // Inicializar estado de los campos condicionales
            const visionRadio = document.querySelector('input[name="postnatal_problemas_vision"]:checked');
            if (visionRadio && visionRadio.value === 'si') {
                document.getElementById('vision-details').classList.remove('hidden');
            }

            const audicionRadio = document.querySelector('input[name="postnatal_problemas_audicion"]:checked');
            if (audicionRadio && audicionRadio.value === 'si') {
                document.getElementById('audicion-details').classList.remove('hidden');
            }

            // Evaluaciones
            ['neurologica', 'psicologica', 'psiquiatrica', 'psicopedagogica'].forEach(key => {
                const evalRadio = document.querySelector(`input[name="eval_${key}"]:checked`);
                if (evalRadio && evalRadio.value === 'si') {
                    document.getElementById(`eval-${key}-fecha`).classList.remove('hidden');
                }
            });

            // Hábitos de estudio
            const habitosRadio = document.querySelector('input[name="habitos_estudio"]:checked');
            if (habitosRadio && habitosRadio.value === 'si') {
                document.getElementById('habitos-details').classList.remove('hidden');
            }
        }
    </script>

    <!-- Estilos para modo oscuro/claro -->
    <style>
        :root {
            color-scheme: light dark;
        }
        
        /* Transiciones suaves para cambios de tema */
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }
        
        /* Animación para el modal */
        .modal-content {
            transition: transform 0.3s ease, opacity 0.3s ease;
        }
        
        .modal-content.scale-100 {
            transform: scale(1);
            opacity: 1;
        }
        
        .modal-content.scale-95 {
            transform: scale(0.95);
            opacity: 0;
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
        
        /* Mejoras de accesibilidad para formularios */
        input:focus, textarea:focus, select:focus {
            outline: 2px solid transparent;
            outline-offset: 2px;
            ring-width: 2px;
        }
        
        /* Estilos para campos con error */
        .border-red-500 {
            border-color: #ef4444 !important;
        }
        
        .dark .border-red-500 {
            border-color: #dc2626 !important;
        }
        
        /* Estilo para el modal centrado */
        #confirmation-modal {
            backdrop-filter: blur(4px);
        }
        
        #confirmation-modal > div {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .dark #confirmation-modal > div {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
        }
        
        /* Estilos específicos para mejor legibilidad en móvil */
        @media (max-width: 640px) {
            .space-y-1 > * + * {
                margin-top: 0.25rem;
            }
            
            .space-y-2 > * + * {
                margin-top: 0.5rem;
            }
            
            input, textarea, select {
                font-size: 16px !important; /* Evita zoom en iOS */
            }
            
            #confirmation-modal > div {
                width: 95%;
                margin: 1rem;
            }
            
            #modal-title {
                font-size: 1.25rem;
            }
            
            #modal-message {
                font-size: 0.95rem;
            }
            
            #modal-cancel, #modal-confirm {
                padding: 0.75rem 1.5rem;
                font-size: 0.95rem;
            }
        }
        
        @media (max-width: 480px) {
            #confirmation-modal > div {
                width: 100%;
                margin: 0.5rem;
                padding: 1rem;
            }
            
            .flex.justify-center.space-x-4 {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            #modal-cancel, #modal-confirm {
                width: 100%;
                justify-content: center;
            }
        }
        
        /* Soporte para preferencia de movimiento reducido */
        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
            
            .modal-content {
                transition: none !important;
            }
            
            .scroll-behavior-smooth {
                scroll-behavior: auto;
            }
        }
        
        /* Mejorar la legibilidad de los placeholders */
        ::placeholder {
            color: #9CA3AF;
        }
        
        .dark ::placeholder {
            color: #6B7280;
        }
        
        /* Estilo para campos readonly */
        input[readonly], textarea[readonly] {
            cursor: not-allowed;
            opacity: 0.8;
        }
        
        /* Estilo para campos required */
        .required-field:invalid {
            border-color: #ef4444;
        }
        
        .dark .required-field:invalid {
            border-color: #dc2626;
        }
    </style>
</x-app-layout>