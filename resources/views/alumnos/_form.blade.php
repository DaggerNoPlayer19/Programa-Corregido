@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
    <!-- Nombre -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
            Nombre *
        </label>
        <input name="nombre" 
               id="nombre"
               value="{{ old('nombre', $alumno->nombre ?? '') }}" 
               required
               class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                      transition-colors duration-300 text-sm
                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                      placeholder-gray-400 dark:placeholder-gray-500">
        @error('nombre')
            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
        @enderror
    </div>

    <!-- Apellido Paterno -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
            Apellido Paterno *
        </label>
        <input name="apellido_paterno" 
               id="apellido_paterno"
               value="{{ old('apellido_paterno', $alumno->apellido_paterno ?? '') }}" 
               required
               class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                      transition-colors duration-300 text-sm
                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                      placeholder-gray-400 dark:placeholder-gray-500">
        @error('apellido_paterno')
            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
        @enderror
    </div>

    <!-- Apellido Materno -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
            Apellido Materno *
        </label>
        <input name="apellido_materno" 
               id="apellido_materno"
               value="{{ old('apellido_materno', $alumno->apellido_materno ?? '') }}" 
               required
               class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                      transition-colors duration-300 text-sm
                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                      placeholder-gray-400 dark:placeholder-gray-500">
        @error('apellido_materno')
            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
        @enderror
    </div>

    <!-- Correo -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
            Correo *
        </label>
        <input name="correo" 
               id="correo"
               type="email" 
               value="{{ old('correo', $alumno->correo ?? '') }}" 
               required
               class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                      transition-colors duration-300 text-sm
                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                      placeholder-gray-400 dark:placeholder-gray-500">
        @error('correo')
            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
        @enderror
    </div>

    <!-- Matrícula -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
            Matrícula *
        </label>
        <input name="matricula" 
               id="matricula"
               value="{{ old('matricula', $alumno->matricula ?? '') }}" 
               required
               class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                      transition-colors duration-300 text-sm
                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                      placeholder-gray-400 dark:placeholder-gray-500">
        @error('matricula')
            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
        @enderror
    </div>

    <!-- Estado -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
            Estado *
        </label>
        <select name="estado" 
                id="estado"
                required
                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                       transition-colors duration-300 text-sm 
                       bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
            <option value="">Selecciona un estado</option>
            <option value="activo" {{ (old('estado', $alumno->estado ?? '') == 'activo') ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ (old('estado', $alumno->estado ?? '') == 'inactivo') ? 'selected' : '' }}>Inactivo</option>
        </select>
        @error('estado')
            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
        @enderror
    </div>

       <!-- Fecha de nacimiento -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
            Fecha de nacimiento *
            <span class="text-xs text-gray-500 dark:text-gray-400 ml-1">
                (Edad entre 16 y 40 años)
            </span>
        </label>
        <input name="fecha_nacimiento" 
               id="fecha_nacimiento"
               type="date" 
               value="{{ old('fecha_nacimiento', isset($alumno->fecha_nacimiento) ? $alumno->fecha_nacimiento->format('Y-m-d') : '') }}" 
               required
               min="{{ \Carbon\Carbon::now()->subYears(40)->format('Y-m-d') }}"
               max="{{ \Carbon\Carbon::now()->subYears(16)->format('Y-m-d') }}"
               class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                      transition-colors duration-300 text-sm
                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                      @error('fecha_nacimiento') border-red-500 dark:border-red-500 @enderror">
        @error('fecha_nacimiento')
            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
        @enderror
        
        <!-- Mostrar rango de fechas permitidas -->
        <!-- <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
            Fecha permitida: {{ \Carbon\Carbon::now()->subYears(40)->format('d/m/Y') }} 
            al {{ \Carbon\Carbon::now()->subYears(16)->format('d/m/Y') }}
        </p> -->
        
        <!-- Mostrar edad calculada -->
        <!-- <div id="edadCalculada" class="text-xs text-blue-600 dark:text-blue-400 mt-1 hidden">
            Edad calculada: <span id="edadTexto"></span> años
        </div> -->
        
        <!-- Mensaje de error para edad -->
        <div id="errorEdad" class="text-xs text-red-500 dark:text-red-400 mt-1 hidden">
            <i class="fas fa-exclamation-circle mr-1"></i>
            <span id="errorEdadTexto"></span>
        </div>
    </div>

    <!-- Espacio vacío para alinear en desktop -->
    <div class="hidden md:block"></div>

    <!-- Descripción (NO REQUERIDO) -->
    <div class="col-span-1 md:col-span-2 space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
            Descripción
        </label>
        <textarea name="descripcion" 
                  id="descripcion"
                  rows="4" 
                  class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                         focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                         transition-colors duration-300 text-sm resize-vertical
                         bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                         placeholder-gray-400 dark:placeholder-gray-500">{{ old('descripcion', $alumno->descripcion ?? '') }}</textarea>
        @error('descripcion')
            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
        @enderror
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Este campo es opcional</p>
    </div>

    <!-- Select de carreras (REQUERIDO) -->
    <div class="col-span-1 md:col-span-2 space-y-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors duration-300">
            Carrera *
        </label>
        <select name="carrera_id" 
                id="carrera_id"
                required
                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                       transition-colors duration-300 text-sm 
                       bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
            <option value="">Selecciona una carrera</option>
            @foreach($carreras as $carrera)
                <option value="{{ $carrera->idcarrera }}" 
                        {{ (old('carrera_id', $alumno->carrera_id ?? '') == $carrera->idcarrera) ? 'selected' : '' }}>
                    {{ $carrera->descripcion }}
                </option>
            @endforeach
        </select>
        @error('carrera_id')
            <p class="text-red-500 dark:text-red-400 text-xs mt-1 transition-colors duration-300">{{ $message }}</p>
        @enderror
    </div>
</div>

<!-- Botón de guardar -->
<div class="mt-6 flex justify-end">
    <button type="button" 
            onclick="validateAndShowCreateConfirmation()" 
            class="px-6 py-3 bg-green-600 dark:bg-green-700 text-white rounded-lg 
                   hover:bg-green-700 dark:hover:bg-green-600 transition-colors duration-300 
                   text-sm font-medium flex items-center">
        <i class="fas fa-save mr-2"></i>Guardar
    </button>
</div>

<!-- Modal de Validación de Campos Vacíos -->
<div id="validationModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-sm w-full mx-auto transform transition-all">
        <!-- Header del Modal -->
        <div class="p-6 border-b border-gray-200 dark:border-gray-700 text-center">
            <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">Campos Requeridos</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                Por favor completa los siguientes campos obligatorios:
            </p>
            <div id="missingFieldsList" class="text-left bg-red-50 dark:bg-red-900/20 p-4 rounded-lg max-h-40 overflow-y-auto">
                <!-- Los campos faltantes se insertarán aquí -->
            </div>
        </div>

        <!-- Footer del Modal -->
        <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex justify-center">
            <button type="button" 
                    onclick="hideValidationModal()"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 
                           text-white rounded-lg transition-colors duration-300 text-sm font-medium w-32">
                <i class="fas fa-check mr-2"></i>Entendido
            </button>
        </div>
    </div>
</div>

<!-- Modal de Error de Email -->
<div id="emailErrorModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-sm w-full mx-auto transform transition-all">
        <!-- Header del Modal -->
        <div class="p-6 border-b border-gray-200 dark:border-gray-700 text-center">
            <div class="w-16 h-16 rounded-full bg-orange-100 dark:bg-orange-900 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-circle text-orange-600 dark:text-orange-400 text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">Correo Inválido</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                El correo electrónico ingresado no tiene un formato válido.
            </p>
        </div>

        <!-- Footer del Modal -->
        <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex justify-center">
            <button type="button" 
                    onclick="hideEmailErrorModal()"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 
                           text-white rounded-lg transition-colors duration-300 text-sm font-medium w-32">
                <i class="fas fa-check mr-2"></i>Corregir
            </button>
        </div>
    </div>
</div>

<!-- Modal de Error de Edad -->
<div id="edadErrorModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-sm w-full mx-auto transform transition-all">
        <!-- Header del Modal -->
        <div class="p-6 border-b border-gray-200 dark:border-gray-700 text-center">
            <div class="w-16 h-16 rounded-full bg-orange-100 dark:bg-orange-900 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-orange-600 dark:text-orange-400 text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">Edad Inválida</h3>
            <p id="edadErrorMensaje" class="text-sm text-gray-600 dark:text-gray-400">
                <!-- El mensaje se insertará aquí -->
            </p>
        </div>

        <!-- Footer del Modal -->
        <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex justify-center">
            <button type="button" 
                    onclick="hideEdadErrorModal()"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 
                           text-white rounded-lg transition-colors duration-300 text-sm font-medium w-32">
                <i class="fas fa-check mr-2"></i>Corregir
            </button>
        </div>
    </div>
</div>

<script>
    // Variables globales para límites de edad de ALUMNO
    const EDAD_MINIMA_ALUMNO = 16;
    const EDAD_MAXIMA_ALUMNO = 40;
    
    // Calcular fechas límite para alumno
    const fechaActual = new Date();
    const fechaMaximaAlumno = new Date();
    const fechaMinimaAlumno = new Date();
    
    fechaMaximaAlumno.setFullYear(fechaActual.getFullYear() - EDAD_MINIMA_ALUMNO);
    fechaMinimaAlumno.setFullYear(fechaActual.getFullYear() - EDAD_MAXIMA_ALUMNO);
    
    // Formatear fechas para input type="date" (YYYY-MM-DD)
    const fechaMaximaAlumnoStr = fechaMaximaAlumno.toISOString().split('T')[0];
    const fechaMinimaAlumnoStr = fechaMinimaAlumno.toISOString().split('T')[0];
    
    // Función para validar fecha de ALUMNO
    function validarFechaNacimientoAlumno(fechaStr) {
        if (!fechaStr) return { valido: false, error: 'La fecha de nacimiento es requerida' };
        
        // Verificar que sea una fecha válida
        const fecha = new Date(fechaStr);
        if (isNaN(fecha.getTime())) {
            return { valido: false, error: 'La fecha ingresada no es válida' };
        }
        
        // Verificar que no sea futura
        if (fecha > new Date()) {
            return { valido: false, error: 'La fecha no puede ser futura' };
        }
        
        // Validar año mínimo (1980 para alumnos hasta 40 años)
        if (fecha.getFullYear() < 1980) {
            return { 
                valido: false, 
                error: 'La fecha de nacimiento no es válida para un alumno (mínimo año 1980)'
            };
        }
        
        // Calcular edad
        const edad = calcularEdad(fechaStr);
        
        // Validar rango de edad para ALUMNO
        if (edad < EDAD_MINIMA_ALUMNO) {
            return { 
                valido: false, 
                error: `La edad mínima es ${EDAD_MINIMA_ALUMNO} años. Edad calculada: ${edad} años`,
                edad: edad
            };
        }
        
        if (edad > EDAD_MAXIMA_ALUMNO) {
            return { 
                valido: false, 
                error: `La edad máxima es ${EDAD_MAXIMA_ALUMNO} años. Edad calculada: ${edad} años`,
                edad: edad
            };
        }
        
        return { valido: true, edad: edad };
    }
    
    // Función para mostrar modal de error de edad
    function showEdadErrorModal(mensaje) {
        const modal = document.getElementById('edadErrorModal');
        const mensajeElement = document.getElementById('edadErrorMensaje');
        
        mensajeElement.textContent = mensaje;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    
    // Función para ocultar modal de error de edad
    function hideEdadErrorModal() {
        const modal = document.getElementById('edadErrorModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        
        // Enfocar el campo de fecha
        const fechaField = document.getElementById('fecha_nacimiento');
        if (fechaField) {
            fechaField.focus();
            fechaField.select();
        }
    }
    
    // Función para mostrar modal de validación de campos vacíos
    function showValidationModal(missingFields) {
        const modal = document.getElementById('validationModal');
        const listElement = document.getElementById('missingFieldsList');
        
        // Limpiar lista anterior
        listElement.innerHTML = '';
        
        // Crear lista de campos faltantes
        let listHTML = '<ul class="space-y-2">';
        missingFields.forEach((field, index) => {
            listHTML += `
                <li class="flex items-start">
                    <span class="text-red-600 dark:text-red-400 mr-2">•</span>
                    <span class="text-gray-700 dark:text-gray-300 text-sm">${field}</span>
                </li>
            `;
        });
        listHTML += '</ul>';
        
        listElement.innerHTML = listHTML;
        
        // Mostrar modal
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    // Función para ocultar modal de validación
    function hideValidationModal() {
        const modal = document.getElementById('validationModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        
        // Enfocar el primer campo vacío después de cerrar el modal
        const { emptyFields } = getEmptyRequiredFields();
        if (emptyFields.length > 0) {
            emptyFields[0].focus();
        }
    }

    // Función para mostrar modal de error de email
    function showEmailErrorModal() {
        const modal = document.getElementById('emailErrorModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    // Función para ocultar modal de error de email
    function hideEmailErrorModal() {
        const modal = document.getElementById('emailErrorModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        
        // Enfocar el campo de email
        const emailField = document.getElementById('correo');
        if (emailField) {
            emailField.focus();
            emailField.select();
        }
    }

    // Función para obtener campos requeridos vacíos
    function getEmptyRequiredFields() {
        const requiredFields = [
            { id: 'nombre', element: document.getElementById('nombre'), name: 'Nombre' },
            { id: 'apellido_paterno', element: document.getElementById('apellido_paterno'), name: 'Apellido Paterno' },
            { id: 'apellido_materno', element: document.getElementById('apellido_materno'), name: 'Apellido Materno' },
            { id: 'correo', element: document.getElementById('correo'), name: 'Correo' },
            { id: 'matricula', element: document.getElementById('matricula'), name: 'Matrícula' },
            { id: 'estado', element: document.getElementById('estado'), name: 'Estado' },
            { id: 'fecha_nacimiento', element: document.getElementById('fecha_nacimiento'), name: 'Fecha de nacimiento' },
            { id: 'carrera_id', element: document.getElementById('carrera_id'), name: 'Carrera' }
        ];

        const emptyFields = [];
        const missingFields = [];

        requiredFields.forEach(field => {
            if (field.element) {
                let isEmpty = false;
                
                if (field.element.type === 'select-one') {
                    // Para select
                    if (!field.element.value) {
                        isEmpty = true;
                    }
                } else {
                    // Para inputs
                    if (!field.element.value.trim()) {
                        isEmpty = true;
                    }
                }
                
                if (isEmpty) {
                    emptyFields.push(field.element);
                    missingFields.push(field.name);
                    
                    // Marcar campo con borde rojo
                    field.element.classList.add('border-red-500', 'dark:border-red-500');
                    
                    // Remover el borde rojo después de que se complete
                    field.element.addEventListener('input', function() {
                        if (this.value.trim()) {
                            this.classList.remove('border-red-500', 'dark:border-red-500');
                        }
                    });
                    
                    field.element.addEventListener('change', function() {
                        if (this.value) {
                            this.classList.remove('border-red-500', 'dark:border-red-500');
                        }
                    });
                }
            }
        });

        return { emptyFields, missingFields };
    }

    // Función para validar campos requeridos
    function validateForm() {
        const { emptyFields, missingFields } = getEmptyRequiredFields();
        
        // Validar formato de email si está lleno
        const emailField = document.getElementById('correo');
        if (emailField && emailField.value.trim()) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailField.value)) {
                // Marcar campo de email
                emailField.classList.add('border-red-500', 'dark:border-red-500');
                
                // Mostrar modal de error de email
                showEmailErrorModal();
                return false;
            }
        }
        
        // Validar fecha de nacimiento de ALUMNO
        const fechaField = document.getElementById('fecha_nacimiento');
        if (fechaField.value) {
            const validacionFecha = validarFechaNacimientoAlumno(fechaField.value);
            
            if (!validacionFecha.valido) {
                showEdadErrorModal(validacionFecha.error);
                return false;
            }
        }

        // Si hay campos vacíos, mostrar modal de validación
        if (emptyFields.length > 0) {
            showValidationModal(missingFields);
            return false;
        }

        return true;
    }
    
    // Función para actualizar visualización de edad
    function actualizarEdadCalculada() {
        const fechaField = document.getElementById('fecha_nacimiento');
        const edadCalculadaDiv = document.getElementById('edadCalculada');
        const edadTexto = document.getElementById('edadTexto');
        const errorEdadDiv = document.getElementById('errorEdad');
        const errorEdadTexto = document.getElementById('errorEdadTexto');
        
        if (fechaField.value) {
            const validacion = validarFechaNacimientoAlumno(fechaField.value);
            
            if (validacion.valido) {
                // Mostrar edad calculada
                edadTexto.textContent = validacion.edad;
                edadCalculadaDiv.classList.remove('hidden');
                errorEdadDiv.classList.add('hidden');
                
                // Añadir borde verde si la edad es válida
                fechaField.classList.remove('border-red-500', 'dark:border-red-500');
                fechaField.classList.add('border-green-500', 'dark:border-green-500');
            } else {
                // Mostrar error
                errorEdadTexto.textContent = validacion.error;
                errorEdadDiv.classList.remove('hidden');
                edadCalculadaDiv.classList.add('hidden');
                
                // Añadir borde rojo
                fechaField.classList.remove('border-green-500', 'dark:border-green-500');
                fechaField.classList.add('border-red-500', 'dark:border-red-500');
            }
        } else {
            // Ocultar ambos si no hay fecha
            edadCalculadaDiv.classList.add('hidden');
            errorEdadDiv.classList.add('hidden');
            
            // Quitar bordes especiales
            fechaField.classList.remove('border-green-500', 'dark:border-green-500', 'border-red-500', 'dark:border-red-500');
        }
    }
    
    // Función para validar y mostrar confirmación de creación
    function validateAndShowCreateConfirmation() {
        if (validateForm()) {
            // Si pasa validación, mostrar modal de confirmación de creación
            // (Esta función debe estar definida en el layout principal)
            if (typeof showCreateConfirmation === 'function') {
                showCreateConfirmation();
            }
        }
    }

    // Validación en tiempo real
    document.addEventListener('DOMContentLoaded', function() {
        const requiredFields = document.querySelectorAll('input[required], select[required]');
        
        // Establecer límites en el input de fecha para ALUMNO
        const fechaField = document.getElementById('fecha_nacimiento');
        if (fechaField) {
            // Establecer atributos min y max para ALUMNO
            fechaField.setAttribute('min', fechaMinimaAlumnoStr);
            fechaField.setAttribute('max', fechaMaximaAlumnoStr);
            
            // Validar fecha al cambiar
            fechaField.addEventListener('change', actualizarEdadCalculada);
            fechaField.addEventListener('input', actualizarEdadCalculada);
            fechaField.addEventListener('blur', actualizarEdadCalculada);
            
            // Validar al cargar si hay valor
            if (fechaField.value) {
                setTimeout(() => actualizarEdadCalculada(), 100);
            }
            
            // Prevenir fechas inválidas con el teclado
            fechaField.addEventListener('keydown', function(e) {
                // Permitir teclas de control
                if ([8, 9, 13, 27, 46].includes(e.keyCode) || 
                    (e.keyCode >= 37 && e.keyCode <= 40)) {
                    return;
                }
                
                // Bloquear entrada manual no numérica en ciertas posiciones
                const pos = this.selectionStart;
                const value = this.value;
                
                // En posiciones de guiones, solo permitir guiones
                if ((pos === 4 || pos === 7) && e.key !== '-') {
                    e.preventDefault();
                }
            });
        }
        
        // Cerrar modales con ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                hideValidationModal();
                hideEmailErrorModal();
                hideEdadErrorModal();
            }
        });

        // Cerrar modales al hacer clic fuera
        document.getElementById('validationModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideValidationModal();
            }
        });

        document.getElementById('emailErrorModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideEmailErrorModal();
            }
        });
        
        document.getElementById('edadErrorModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideEdadErrorModal();
            }
        });

        // Validación en tiempo real para campos vacíos
        requiredFields.forEach(field => {
            field.addEventListener('blur', function() {
                if (!this.value.trim() && this.type !== 'select-one') {
                    this.classList.add('border-red-500', 'dark:border-red-500');
                } else if (this.type === 'select-one' && !this.value) {
                    this.classList.add('border-red-500', 'dark:border-red-500');
                } else {
                    this.classList.remove('border-red-500', 'dark:border-red-500');
                }
            });

            // Quitar el borde rojo al empezar a escribir/seleccionar
            field.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.classList.remove('border-red-500', 'dark:border-red-500');
                }
            });

            field.addEventListener('change', function() {
                if (this.value) {
                    this.classList.remove('border-red-500', 'dark:border-red-500');
                }
            });
        });

        // Validación específica para email en tiempo real
        const emailField = document.getElementById('correo');
        if (emailField) {
            emailField.addEventListener('blur', function() {
                if (this.value.trim()) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(this.value)) {
                        this.classList.add('border-red-500', 'dark:border-red-500');
                    } else {
                        this.classList.remove('border-red-500', 'dark:border-red-500');
                    }
                }
            });
        }
    });
</script>

<!-- Estilos para los modales -->
<style>
    /* Animación para modales */
    #validationModal > div,
    #emailErrorModal > div,
    #edadErrorModal > div {
        animation: modalFadeIn 0.3s ease-out;
    }
    
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    /* Overlay de los modales */
    #validationModal,
    #emailErrorModal,
    #edadErrorModal {
        backdrop-filter: blur(4px);
    }
    
    /* Scroll personalizado para la lista de campos */
    #missingFieldsList::-webkit-scrollbar {
        width: 6px;
    }
    
    #missingFieldsList::-webkit-scrollbar-track {
        background: #fecaca;
        border-radius: 3px;
    }
    
    #missingFieldsList::-webkit-scrollbar-thumb {
        background: #f87171;
        border-radius: 3px;
    }
    
    .dark #missingFieldsList::-webkit-scrollbar-track {
        background: #7f1d1d;
    }
    
    .dark #missingFieldsList::-webkit-scrollbar-thumb {
        background: #dc2626;
    }
    
    /* Estados del input de fecha */
    #fecha_nacimiento.border-green-500 {
        border-color: #10b981 !important;
    }
    
    .dark #fecha_nacimiento.dark\:border-green-500 {
        border-color: #047857 !important;
    }
    
    #fecha_nacimiento.border-red-500 {
        border-color: #ef4444 !important;
    }
    
    .dark #fecha_nacimiento.dark\:border-red-500 {
        border-color: #f87171 !important;
    }
</style>