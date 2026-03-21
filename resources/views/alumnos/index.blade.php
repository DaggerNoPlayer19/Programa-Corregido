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
                <!-- Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-gray-100 transition-colors duration-300">Gestión de Alumnos</h2>
                    
                    <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                        {{-- Botón de exportar PDF --}}
                        {{-- Botón de Bitácora --}}
<button type="button" 
        onclick="abrirModalBitacora()"
        class="px-3 py-2 sm:px-4 sm:py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 text-white rounded-lg w-full sm:w-auto text-center text-sm sm:text-base transition-colors duration-300 flex items-center justify-center">
    <i class="fas fa-history mr-1"></i>
    Bitácora
</button>
                        <button type="button" 
                                onclick="mostrarOpcionesExportar()"
                                class="px-3 py-2 sm:px-4 sm:py-2 bg-purple-600 hover:bg-purple-700 dark:bg-purple-700 dark:hover:bg-purple-600 text-white rounded-lg w-full sm:w-auto text-center text-sm sm:text-base transition-colors duration-300 mb-2 sm:mb-0">
                            <i class="fas fa-file-pdf mr-1"></i>Exportar PDF
                        </button>
                        
                        {{-- Botón Agregar --}}
                        <a href="{{ route('alumnos.create') }}" class="px-3 py-2 sm:px-4 sm:py-2 bg-green-600 hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-600 text-white rounded-lg w-full sm:w-auto text-center text-sm sm:text-base transition-colors duration-300">
                            <i class="fas fa-plus mr-1"></i>Agregar
                        </a>
                        <!-- Botón Importar CSV -->
<button type="button" 
        onclick="mostrarModalCSV()"
        class="px-3 py-2 sm:px-4 sm:py-2 bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-700 dark:hover:bg-indigo-600 text-white rounded-lg w-full sm:w-auto text-center text-sm sm:text-base transition-colors duration-300">
    <i class="fas fa-upload mr-1"></i>Importar CSV
</button>
                    </div>
                </div>

                <!-- Mensajes de éxito/error -->
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 rounded-lg border border-green-200 dark:border-green-800 transition-colors duration-300">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300 rounded-lg border border-red-200 dark:border-red-800 transition-colors duration-300">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                {{-- Formulario de búsqueda --}}
                <form method="GET" action="{{ route('alumnos.index') }}" class="mb-4">
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input name="matricula" type="text" placeholder="Buscar por matrícula"
                               value="{{ request('matricula') }}"
                               class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg w-full text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-300" />

                        <select name="carrera_id" class="px-2 py-2 border border-gray-300 dark:border-gray-600 rounded-lg w-full sm:w-auto text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white transition-colors duration-300">
                            <option value="">Todas las carreras</option>
                            @foreach($carreras as $carrera)
                                <option value="{{ $carrera->idcarrera }}"
                                    {{ request('carrera_id') == $carrera->idcarrera ? 'selected' : '' }}>
                                    {{ $carrera->descripcion }}
                                </option>
                            @endforeach
                        </select>

                        <!-- Filtro de estado -->
                        <select name="estado" class="px-2 py-2 border border-gray-300 dark:border-gray-600 rounded-lg w-full sm:w-auto text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white transition-colors duration-300">
                            <option value="">Todos los estados</option>
                            <option value="activo" {{ request('estado') == 'activo' ? 'selected' : '' }}>Activos</option>
                            <option value="inactivo" {{ request('estado') == 'inactivo' ? 'selected' : '' }}>Inactivos</option>
                        </select>

                        <div class="flex gap-2 w-full sm:w-auto">
                            <button type="submit" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 dark:bg-gray-700 dark:hover:bg-gray-600 text-white rounded-lg w-full sm:w-auto text-sm sm:text-base transition-colors duration-300 flex items-center justify-center">
                                <i class="fas fa-search mr-1"></i>Filtrar
                            </button>
                            
                            @if(request('matricula') || request('carrera_id') || request('estado'))
                                <button type="button" onclick="clearSearch()"
                                        class="px-4 py-2 bg-yellow-500 dark:bg-yellow-600 text-white rounded-lg w-full sm:w-auto text-sm sm:text-base hover:bg-yellow-600 dark:hover:bg-yellow-500 transition-colors duration-300 flex items-center justify-center">
                                    <i class="fas fa-times mr-1"></i>Limpiar
                                </button>
                            @endif
                        </div>
                    </div>
                    
                    @if(request('matricula') || request('carrera_id') || request('estado'))
                        <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            <i class="fas fa-info-circle mr-1"></i>
                            Mostrando resultados para:
                            @if(request('matricula'))
                                Matrícula: "<span class="font-medium">{{ request('matricula') }}</span>"
                            @endif
                            @if((request('matricula') && request('carrera_id')) || (request('matricula') && request('estado')))
                                y 
                            @endif
                            @if(request('carrera_id'))
                                @php
                                    $carreraSeleccionada = $carreras->firstWhere('idcarrera', request('carrera_id'));
                                @endphp
                                Carrera: "<span class="font-medium">{{ $carreraSeleccionada->descripcion ?? 'Carrera seleccionada' }}</span>"
                            @endif
                            @if((request('carrera_id') && request('estado')) || (request('matricula') && request('estado') && !request('carrera_id')))
                                y 
                            @endif
                            @if(request('estado'))
                                Estado: "<span class="font-medium">{{ request('estado') }}</span>"
                            @endif
                        </div>
                    @endif
                </form>

                <!-- Estadísticas rápidas
                <div class="mb-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div class="bg-blue-50 dark:bg-blue-900/20 p-3 rounded-lg border border-blue-200 dark:border-blue-800">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-800 rounded-full flex items-center justify-center">
                                    <i class="fas fa-users text-blue-600 dark:text-blue-400"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-blue-900 dark:text-blue-300">Total Alumnos</p>
                                <p class="text-xl font-bold text-blue-700 dark:text-blue-400">{{ $alumnos->total() }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-green-50 dark:bg-green-900/20 p-3 rounded-lg border border-green-200 dark:border-green-800">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 dark:bg-green-800 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user-check text-green-600 dark:text-green-400"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-900 dark:text-green-300">Activos</p>
                                <p class="text-xl font-bold text-green-700 dark:text-green-400">
                                    {{ $alumnos->where('estado', 'activo')->count() }}
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-red-50 dark:bg-red-900/20 p-3 rounded-lg border border-red-200 dark:border-red-800">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-red-100 dark:bg-red-800 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user-slash text-red-600 dark:text-red-400"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-900 dark:text-red-300">Inactivos</p>
                                <p class="text-xl font-bold text-red-700 dark:text-red-400">
                                    {{ $alumnos->where('estado', 'inactivo')->count() }}
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-purple-50 dark:bg-purple-900/20 p-3 rounded-lg border border-purple-200 dark:border-purple-800">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-800 rounded-full flex items-center justify-center">
                                    <i class="fas fa-graduation-cap text-purple-600 dark:text-purple-400"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-purple-900 dark:text-purple-300">Con Carrera</p>
                                <p class="text-xl font-bold text-purple-700 dark:text-purple-400">
                                    {{ $alumnos->whereNotNull('carrera_id')->count() }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div> -->

                <!-- VISTA PARA MÓVIL - Tarjetas -->
                <div class="block md:hidden space-y-3">
                    @forelse($alumnos as $alumno)
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 shadow-sm dark:shadow-gray-900/30 transition-colors duration-300 hover:shadow-md">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $alumno->matricula }}</p>
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $alumno->estado == 'activo' 
                                            ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' 
                                            : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' }}">
                                        {{ $alumno->estado }}
                                    </span>
                                    @if(!$alumno->user_id && $alumno->estado == 'inactivo')
                                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400">
                                            <i class="fas fa-user-slash text-xs mr-1"></i>Sin usuario
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400 mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-envelope mr-2 text-gray-400 dark:text-gray-500"></i>
                                    <span class="truncate">{{ $alumno->correo }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-graduation-cap mr-2 text-gray-400 dark:text-gray-500"></i>
                                    <span>{{ $alumno->carrera->descripcion ?? 'Sin carrera' }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-birthday-cake mr-2 text-gray-400 dark:text-gray-500"></i>
                                    <span>{{ optional($alumno->fecha_nacimiento)->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            
                            <div class="flex justify-end space-x-2 pt-2 border-t border-gray-100 dark:border-gray-700">
                                <a href="{{ route('alumnos.show', $alumno) }}" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 text-white rounded text-sm transition-colors duration-300 flex items-center">
                                    <i class="fas fa-eye mr-1"></i>Ver
                                </a>
                                <a href="{{ route('alumnos.edit', $alumno) }}" 
                                   class="px-3 py-1 bg-yellow-600 dark:bg-yellow-700 text-white rounded text-sm hover:bg-yellow-700 dark:hover:bg-yellow-600 transition-colors duration-300 flex items-center">
                                    <i class="fas fa-edit mr-1"></i>Editar
                                </a>
                                
                                @if($alumno->estado == 'activo')
                                    <!-- Botón para dar de baja -->
                                    <form id="delete-mobile-{{ $alumno->id }}" method="POST" action="{{ route('alumnos.destroy', $alumno) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete('delete-mobile-{{ $alumno->id }}')" 
                                                class="px-3 py-1 bg-red-600 dark:bg-red-700 text-white rounded text-sm hover:bg-red-700 dark:hover:bg-red-600 transition-colors duration-300 flex items-center">
                                            <i class="fas fa-user-slash mr-1"></i>Baja
                                        </button>
                                    </form>
                                @else
                                    <!-- Botón para reactivar -->
                                    <form id="reactivar-mobile-{{ $alumno->id }}" method="POST" action="{{ route('alumnos.reactivar', $alumno) }}" class="inline">
                                        @csrf
                                        <button type="button" onclick="confirmReactivar('reactivar-mobile-{{ $alumno->id }}')" 
                                                class="px-3 py-1 bg-green-600 dark:bg-green-700 text-white rounded text-sm hover:bg-green-700 dark:hover:bg-green-600 transition-colors duration-300 flex items-center">
                                            <i class="fas fa-user-check mr-1"></i>Reactivar
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                            <i class="fas fa-users text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                            <p>No hay alumnos registrados</p>
                            @if(request('matricula') || request('carrera_id') || request('estado'))
                                <p class="text-sm mt-2">Intenta con otros criterios de búsqueda</p>
                            @endif
                        </div>
                    @endforelse
                </div>

                {{-- VISTA PARA DESKTOP - Tabla --}}
                <div class="hidden md:block overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                    <table class="w-full min-w-max">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nombre Completo</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Correo</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Matrícula</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Carrera</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Estado</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">F. Nacimiento</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($alumnos as $alumno)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                                    <td class="p-3">
                                        <div class="font-medium text-gray-900 dark:text-gray-100">{{ $alumno->nombre }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}</div>
                                    </td>
                                    <td class="p-3 text-gray-900 dark:text-gray-300">{{ $alumno->correo }}</td>
                                    <td class="p-3 font-mono text-gray-900 dark:text-gray-300">{{ $alumno->matricula }}</td>
                                    <td class="p-3 text-gray-900 dark:text-gray-300">{{ $alumno->carrera->descripcion ?? 'Sin carrera' }}</td>
                                    <td class="p-3">
                                        <div class="flex flex-col gap-1">
                                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                                {{ $alumno->estado == 'activo' 
                                                    ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' 
                                                    : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' }}">
                                                {{ $alumno->estado }}
                                            </span>
                                            @if(!$alumno->user_id && $alumno->estado == 'inactivo')
                                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400">
                                                    <i class="fas fa-user-slash text-xs mr-1"></i>Sin usuario
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-3 text-gray-900 dark:text-gray-300">{{ optional($alumno->fecha_nacimiento)->format('d/m/Y') }}</td>
                                    <td class="p-3">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('alumnos.show', $alumno) }}" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 text-white rounded text-sm transition-colors duration-300 flex items-center" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('alumnos.edit', $alumno) }}" class="px-3 py-1 bg-yellow-600 hover:bg-yellow-700 dark:bg-yellow-700 dark:hover:bg-yellow-600 text-white rounded text-sm transition-colors duration-300 flex items-center" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            @if($alumno->estado == 'activo')
                                                <!-- Botón para dar de baja -->
                                                <form id="delete-{{ $alumno->id }}" method="POST" action="{{ route('alumnos.destroy', $alumno) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick="confirmDelete('delete-{{ $alumno->id }}')" class="px-3 py-1 bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-600 text-white rounded text-sm transition-colors duration-300 flex items-center" title="Dar de baja">
                                                        <i class="fas fa-user-slash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <!-- Botón para reactivar -->
                                                <form id="reactivar-{{ $alumno->id }}" method="POST" action="{{ route('alumnos.reactivar', $alumno) }}" class="inline">
                                                    @csrf
                                                    <button type="button" onclick="confirmReactivar('reactivar-{{ $alumno->id }}')" class="px-3 py-1 bg-green-600 hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-600 text-white rounded text-sm transition-colors duration-300 flex items-center" title="Reactivar">
                                                        <i class="fas fa-user-check"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-6 text-center text-gray-500 dark:text-gray-400">
                                        <i class="fas fa-users text-3xl mb-2 text-gray-300 dark:text-gray-600"></i>
                                        <p>No hay alumnos registrados</p>
                                        @if(request('matricula') || request('carrera_id') || request('estado'))
                                            <p class="text-sm mt-2">Intenta con otros criterios de búsqueda</p>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="mt-6">
                    {{ $alumnos->links() }}
                </div>
            </div>
        </main>
    </div>

    {{-- Modal para opciones de exportación --}}
    <div id="exportModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-auto transform transition-all">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">Exportar a PDF</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Selecciona las opciones para exportar la lista de alumnos
                </p>
            </div>
            
            <div class="p-6">
                <form id="exportForm" action="{{ route('alumnos.exportar.pdf') }}" method="GET">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Exportar por carrera:
                            </label>
                            <select name="pdf_carrera_id" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Todas las carreras</option>
                                @foreach($carreras as $carrera)
                                    <option value="{{ $carrera->idcarrera }}" 
                                            {{ request('carrera_id') == $carrera->idcarrera ? 'selected' : '' }}>
                                        {{ $carrera->descripcion }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Estado:
                            </label>
                            <select name="pdf_estado" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Todos los estados</option>
                                <option value="activo">Activos</option>
                                <option value="inactivo">Inactivos</option>
                            </select>
                        </div>
                        
                        @if(request('matricula'))
                            <input type="hidden" name="pdf_matricula" value="{{ request('matricula') }}">
                        @endif
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Opciones de exportación:
                            </label>
                            <div class="space-y-2">
                                <label class="flex items-center p-2 border border-gray-300 dark:border-gray-600 rounded hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer">
                                    <input type="radio" name="action" value="view" checked 
                                           class="mr-2 text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm text-gray-700 dark:text-gray-300">Ver en el navegador</span>
                                </label>
                                <label class="flex items-center p-2 border border-gray-300 dark:border-gray-600 rounded hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer">
                                    <input type="radio" name="action" value="download" 
                                           class="mr-2 text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm text-gray-700 dark:text-gray-300">Descargar archivo</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" 
                                onclick="ocultarExportModal()"
                                class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300 text-sm">
                            Cancelar
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-purple-600 hover:bg-purple-700 dark:bg-purple-700 dark:hover:bg-purple-600 text-white rounded-lg flex items-center transition-colors duration-300 text-sm">
                            <i class="fas fa-file-export mr-2"></i>
                            Exportar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
{{-- Modal para importar CSV --}}
<div id="csvImportModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full mx-auto transform transition-all">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">
                        <i class="fas fa-file-csv mr-2 text-indigo-600 dark:text-indigo-400"></i>
                        Importar Alumnos desde CSV
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Sube un archivo CSV con los datos de los alumnos. 
                        <strong>La primera fila debe contener los encabezados</strong> y el orden debe ser exactamente el siguiente:
                    </p>
                </div>
                <button onclick="ocultarModalCSV()" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        
        <div class="p-6">
            <div class="mb-6 overflow-x-auto">
                <table class="min-w-full text-sm border border-gray-200 dark:border-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">Columna</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">Requerido</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">Descripción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr><td class="px-3 py-2 font-mono">nombre</td><td class="px-3 py-2"><span class="text-red-600">Sí</span></td><td class="px-3 py-2">Nombre(s) del alumno</td></tr>
                        <tr><td class="px-3 py-2 font-mono">apellido_paterno</td><td class="px-3 py-2"><span class="text-red-600">Sí</span></td><td class="px-3 py-2">Apellido paterno</td></tr>
                        <tr><td class="px-3 py-2 font-mono">apellido_materno</td><td class="px-3 py-2">No</td><td class="px-3 py-2">Apellido materno (puede ir vacío)</td></tr>
                        <tr><td class="px-3 py-2 font-mono">correo</td><td class="px-3 py-2"><span class="text-red-600">Sí</span></td><td class="px-3 py-2">Correo electrónico (único)</td></tr>
                        <tr><td class="px-3 py-2 font-mono">matricula</td><td class="px-3 py-2"><span class="text-red-600">Sí</span></td><td class="px-3 py-2">Matrícula (única, será la contraseña inicial)</td></tr>
                        <tr><td class="px-3 py-2 font-mono">fecha_nacimiento</td><td class="px-3 py-2"><span class="text-red-600">Sí</span></td><td class="px-3 py-2">Formato: YYYY-MM-DD (ej. 2000-01-31)</td></tr>
                        <tr><td class="px-3 py-2 font-mono">carrera_id</td><td class="px-3 py-2"><span class="text-red-600">Sí</span></td><td class="px-3 py-2">ID de la carrera (debe existir en la tabla carreras)</td></tr>
                        <tr><td class="px-3 py-2 font-mono">descripcion</td><td class="px-3 py-2">No</td><td class="px-3 py-2">Observación o descripción adicional</td></tr>
                    </tbody>
                </table>
            </div>
            
            <form id="csvImportForm" action="{{ route('alumnos.import.csv') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Selecciona el archivo CSV
                    </label>
                    <div class="flex items-center justify-center w-full">
                        <label for="csv_file" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:border-gray-600 transition-colors duration-300">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 dark:text-gray-500 mb-2"></i>
                                <p class="mb-1 text-sm text-gray-600 dark:text-gray-400">
                                    <span class="font-semibold">Haz clic para seleccionar</span> o arrastra el archivo
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">CSV (máx. 10MB)</p>
                            </div>
                            <input id="csv_file" name="csv_file" type="file" class="hidden" accept=".csv, text/csv, text/plain" onchange="mostrarNombreArchivo(this)" />
                        </label>
                    </div>
                    <p id="file-name" class="mt-2 text-sm text-gray-600 dark:text-gray-400 hidden">
                        <i class="fas fa-check-circle text-green-600 dark:text-green-400 mr-1"></i>
                        Archivo seleccionado: <span id="file-name-value"></span>
                    </p>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" 
                            onclick="ocultarModalCSV()"
                            class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300 text-sm">
                        Cancelar
                    </button>
                    <button type="submit" 
                            id="submitCsvBtn"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-700 dark:hover:bg-indigo-600 text-white rounded-lg flex items-center transition-colors duration-300 text-sm">
                        <i class="fas fa-upload mr-2"></i>
                        Importar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="modalBitacora" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-auto">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center mr-3">
                        <i class="fas fa-history text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Bitácora de Actividades</h3>
                </div>
                <button onclick="cerrarModalBitacora()" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                Registro de todas las actividades del sistema
            </p>
        </div>
        
        <div class="p-6">
            <form id="formBitacora" action="{{ route('bitacora.exportar') }}" method="GET" target="_blank">
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-calendar-alt mr-1 text-blue-500"></i>
                            Filtrar por fecha
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <input type="date" 
                                       name="fecha_inicio" 
                                       id="fecha_inicio"
                                       value="{{ date('Y-m-d') }}"
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                            </div>
                            <div>
                                <input type="date" 
                                       name="fecha_fin" 
                                       id="fecha_fin"
                                       value="{{ date('Y-m-d') }}"
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 dark:bg-blue-900/20 p-3 rounded-lg border border-blue-200 dark:border-blue-800">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-600 dark:text-blue-400 mt-0.5 mr-2"></i>
                            <div>
                                <p class="text-xs text-blue-800 dark:text-blue-300">
                                    Si no seleccionas fechas, se exportarán TODOS los registros.
                                </p>
                                <p class="text-xs text-blue-700 dark:text-blue-400 mt-1 font-medium">
                                    📋 Formato: Usuario | Acción | Fecha
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" 
                                onclick="cerrarModalBitacora()"
                                class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm">
                            Cancelar
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center transition-colors text-sm">
                            <i class="fas fa-file-pdf mr-2"></i>
                            Exportar PDF
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Funciones para el modal
function abrirModalBitacora() {
    document.getElementById('modalBitacora').classList.remove('hidden');
    document.getElementById('modalBitacora').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function cerrarModalBitacora() {
    document.getElementById('modalBitacora').classList.remove('flex');
    document.getElementById('modalBitacora').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Cerrar con tecla ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        cerrarModalBitacora();
    }
});

// Validar que fecha fin no sea menor a fecha inicio
document.addEventListener('DOMContentLoaded', function() {
    const fechaInicio = document.getElementById('fecha_inicio');
    const fechaFin = document.getElementById('fecha_fin');
    
    if (fechaInicio && fechaFin) {
        fechaInicio.addEventListener('change', function() {
            fechaFin.min = this.value;
            if (fechaFin.value && fechaFin.value < this.value) {
                fechaFin.value = this.value;
            }
        });
    }
});

        // Función para limpiar la búsqueda
        function clearSearch() {
            window.location.href = "{{ route('alumnos.index') }}";
        }

        // Función para confirmar baja de alumno
        function confirmDelete(formId) {
            const form = document.getElementById(formId);
            if (!form) return;
            
            let userName = 'este alumno';
            const row = form.closest('tr');
            if (row) {
                const nameCell = row.querySelector('td:first-child .font-medium');
                if (nameCell) {
                    userName = nameCell.textContent.trim();
                }
            } else {
                const card = form.closest('.bg-white, .dark\\:bg-gray-800');
                if (card) {
                    const nameElement = card.querySelector('h3.font-semibold');
                    if (nameElement) {
                        userName = nameElement.textContent.trim();
                    }
                }
            }
            
            const modalHtml = `
                <div id="dynamicDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-sm w-full mx-auto transform transition-all">
                        <div class="p-6 border-b border-gray-200 dark:border-gray-700 text-center">
                            <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900 flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user-slash text-red-600 dark:text-red-400 text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">¿Dar de baja al Alumno?</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                ¿Estás seguro de dar de baja a <span class="font-semibold">${userName}</span>?
                            </p>
                            
                        </div>
                        
                        <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex justify-center space-x-3">
                            <button type="button" 
                                    onclick="hideDynamicModal()"
                                    class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg 
                                           hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300 text-sm w-24">
                                Cancelar
                            </button>
                            <button type="button" 
                                    onclick="submitDeleteForm('${formId}')"
                                    class="px-4 py-2 bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-600 
                                           text-white rounded-lg transition-colors duration-300 text-sm flex items-center justify-center w-24">
                                <i class="fas fa-user-slash mr-1"></i>
                                Dar de baja
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            document.body.style.overflow = 'hidden';
            
            const closeModal = function(e) {
                if (e.key === 'Escape') {
                    hideDynamicModal();
                }
            };
            document.addEventListener('keydown', closeModal);
            
            setTimeout(() => {
                const modal = document.getElementById('dynamicDeleteModal');
                if (modal) {
                    modal.addEventListener('click', function(e) {
                        if (e.target === this) {
                            hideDynamicModal();
                        }
                    });
                }
            }, 0);
        }

        // Función para confirmar reactivación de alumno
        function confirmReactivar(formId) {
            const form = document.getElementById(formId);
            if (!form) return;
            
            let userName = 'este alumno';
            const row = form.closest('tr');
            if (row) {
                const nameCell = row.querySelector('td:first-child .font-medium');
                if (nameCell) {
                    userName = nameCell.textContent.trim();
                }
            } else {
                const card = form.closest('.bg-white, .dark\\:bg-gray-800');
                if (card) {
                    const nameElement = card.querySelector('h3.font-semibold');
                    if (nameElement) {
                        userName = nameElement.textContent.trim();
                    }
                }
            }
            
            const modalHtml = `
                <div id="dynamicReactivarModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-sm w-full mx-auto transform transition-all">
                        <div class="p-6 border-b border-gray-200 dark:border-gray-700 text-center">
                            <div class="w-16 h-16 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user-check text-green-600 dark:text-green-400 text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">¿Reactivar Alumno?</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                ¿Estás seguro de reactivar a <span class="font-semibold">${userName}</span>?
                            </p>
                            
                        </div>
                        
                        <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex justify-center space-x-3">
                            <button type="button" 
                                    onclick="hideReactivarModal()"
                                    class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg 
                                           hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300 text-sm w-24">
                                Cancelar
                            </button>
                            <button type="button" 
                                    onclick="submitReactivarForm('${formId}')"
                                    class="px-4 py-2 bg-green-600 hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-600 
                                           text-white rounded-lg transition-colors duration-300 text-sm flex items-center justify-center w-24">
                                <i class="fas fa-user-check mr-1"></i>
                                Reactivar
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            document.body.style.overflow = 'hidden';
            
            const closeModal = function(e) {
                if (e.key === 'Escape') {
                    hideReactivarModal();
                }
            };
            document.addEventListener('keydown', closeModal);
            
            setTimeout(() => {
                const modal = document.getElementById('dynamicReactivarModal');
                if (modal) {
                    modal.addEventListener('click', function(e) {
                        if (e.target === this) {
                            hideReactivarModal();
                        }
                    });
                }
            }, 0);
        }

        function hideDynamicModal() {
            const modal = document.getElementById('dynamicDeleteModal');
            if (modal) {
                modal.remove();
                document.body.style.overflow = 'auto';
            }
        }

        function hideReactivarModal() {
            const modal = document.getElementById('dynamicReactivarModal');
            if (modal) {
                modal.remove();
                document.body.style.overflow = 'auto';
            }
        }

        function submitDeleteForm(formId) {
            const submitBtn = document.querySelector('#dynamicDeleteModal button[onclick^="submitDeleteForm"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                submitBtn.disabled = true;
            }
            
            const form = document.getElementById(formId);
            if (form) {
                form.submit();
            }
        }

        function submitReactivarForm(formId) {
            const submitBtn = document.querySelector('#dynamicReactivarModal button[onclick^="submitReactivarForm"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                submitBtn.disabled = true;
            }
            
            const form = document.getElementById(formId);
            if (form) {
                form.submit();
            }
        }
        
        // Funciones para el modal de exportación
        function mostrarOpcionesExportar() {
            const modal = document.getElementById('exportModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
                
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

        // Inicialización
        document.addEventListener('DOMContentLoaded', function() {
            // Detectar tema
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

            // Mantener filtros en formulario de exportación
            const exportForm = document.getElementById('exportForm');
            if (exportForm) {
                const urlParams = new URLSearchParams(window.location.search);
                const carreraId = urlParams.get('carrera_id');
                const estado = urlParams.get('estado');
                const matricula = urlParams.get('matricula');
                
                if (carreraId) {
                    const select = exportForm.querySelector('select[name="pdf_carrera_id"]');
                    if (select) select.value = carreraId;
                }
                
                if (estado) {
                    const selectEstado = exportForm.querySelector('select[name="pdf_estado"]');
                    if (selectEstado) selectEstado.value = estado;
                }
                
                if (matricula) {
                    let hiddenInput = exportForm.querySelector('input[name="pdf_matricula"]');
                    if (!hiddenInput) {
                        hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'pdf_matricula';
                        exportForm.appendChild(hiddenInput);
                    }
                    hiddenInput.value = matricula;
                }
            }
        });
        // Funciones para el modal de importación CSV
function mostrarModalCSV() {
    const modal = document.getElementById('csvImportModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
    
    // Cerrar al hacer clic fuera del modal
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            ocultarModalCSV();
        }
    });
    
    // Cerrar con tecla ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            ocultarModalCSV();
        }
    });
}

function ocultarModalCSV() {
    const modal = document.getElementById('csvImportModal');
    modal.classList.remove('flex');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
    
    // Limpiar formulario
    const form = document.getElementById('csvImportForm');
    form.reset();
    document.getElementById('file-name').classList.add('hidden');
}

function mostrarNombreArchivo(input) {
    const fileName = document.getElementById('file-name');
    const fileNameValue = document.getElementById('file-name-value');
    if (input.files && input.files.length > 0) {
        fileNameValue.textContent = input.files[0].name;
        fileName.classList.remove('hidden');
    } else {
        fileName.classList.add('hidden');
    }
}

// Mostrar errores de importación si existen
@if(session('import_errors'))
    Swal.fire({
        icon: '{{ session('warning') ? 'warning' : 'error' }}',
        title: 'Errores en la importación',
        html: `<div style="text-align: left; max-height: 300px; overflow-y: auto;">
                @foreach(session('import_errors') as $error)
                    <p style="margin: 5px 0;">{{ $error }}</p>
                @endforeach
               </div>`,
        confirmButtonText: 'Entendido',
        confirmButtonColor: '#4f46e5'
    });
@endif

// Si hay un mensaje de advertencia con errores, también mostramos SweetAlert
@if(session('warning') && session('import_errors'))
    // Ya se mostró arriba
@endif
    </script>

    <!-- Agregar Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Estilos adicionales -->
    <style>
        :root {
            color-scheme: light dark;
        }
        
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }
        
        @media (max-width: 640px) {
            .flex-col .flex {
                flex-direction: column;
            }
            
            .flex-col .flex button {
                width: 100%;
            }
        }
        
        /* Estilos para mejorar accesibilidad */
        button:focus, a:focus {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }
        
        .dark button:focus, .dark a:focus {
            outline-color: #60a5fa;
        }
        
        /* Animación para spinner */
        .fa-spinner {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</x-app-layout> 