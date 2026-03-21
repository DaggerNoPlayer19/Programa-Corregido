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
                <!-- Mensajes de éxito/error -->
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 dark:text-green-400 mr-3"></i>
                            <span class="text-green-800 dark:text-green-300 font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-600 dark:text-red-400 mr-3"></i>
                            <span class="text-red-800 dark:text-red-300 font-medium">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 mr-2"></i>
                            <span class="text-red-800 dark:text-red-300 font-medium">Por favor corrige los siguientes errores:</span>
                        </div>
                        <ul class="list-disc pl-5 text-red-700 dark:text-red-400">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100 transition-colors duration-300">Gestión de Usuarios</h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400 transition-colors duration-300">
                            Administra psicólogos, psicopedagogos y administradores
                        </p>
                    </div>
                    <a href="{{ route('users.create') }}" 
                       class="px-4 py-2 bg-green-600 hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-600 text-white rounded-lg w-full sm:w-auto text-center text-sm sm:text-base transition-colors duration-300 flex items-center justify-center">
                        <i class="fas fa-plus mr-2"></i>Nuevo Usuario
                    </a>
                </div>

                <!-- Filtros -->
                <form method="GET" action="{{ route('users.index') }}" class="mb-6">
                    <div class="flex flex-col md:flex-row gap-3">
                        <!-- Búsqueda -->
                        <div class="flex-1">
                            <input name="search" 
                                   type="text" 
                                   placeholder="Buscar por nombre o email"
                                   value="{{ request('search') }}"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-300">
                        </div>
                        
                        <!-- Filtro por rol -->
                        <div class="w-full md:w-48">
                            <select name="rol_id" 
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white transition-colors duration-300">
                                <option value="">Todos los roles</option>
                                @foreach($roles as $rol)
                                    <option value="{{ $rol->idrol }}" {{ request('rol_id') == $rol->idrol ? 'selected' : '' }}>
                                        {{ $rol->descripcion }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Botones -->
                        <div class="flex gap-2">
                            {{-- Botón de Bitácora --}}
<button type="button" 
        onclick="abrirModalBitacora()"
        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 text-white rounded-lg w-full sm:w-auto text-center text-sm sm:text-base transition-colors duration-300 flex items-center justify-center">
    <i class="fas fa-history mr-2"></i>
    Bitácora
</button>
                            <button type="submit" 
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 text-white rounded-lg text-sm transition-colors duration-300 flex items-center">
                                <i class="fas fa-search mr-2"></i>Buscar
                            </button>
                            <a href="{{ route('users.index') }}" 
                               class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 dark:bg-yellow-600 dark:hover:bg-yellow-700 text-white rounded-lg text-sm transition-colors duration-300 flex items-center">
                                <i class="fas fa-sync-alt mr-2"></i>Limpiar
                            </a>
                        </div>
                    </div>
                </form>

                <!-- VISTA PARA MÓVIL - Tarjetas -->
                <div class="block md:hidden space-y-4">
                    @forelse($users as $user)
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 shadow-sm dark:shadow-gray-900/30 transition-colors duration-300">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="font-semibold text-gray-900 dark:text-gray-100 transition-colors duration-300">{{ $user->name }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 transition-colors duration-300">{{ $user->email }}</p>
                                </div>
                                <span class="px-2 py-1 rounded-full text-xs font-medium transition-colors duration-300
                                    @if($user->rol_id == 3)
                                        bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300
                                    @elseif(in_array($user->rol_id, [1, 2]))
                                        bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                                    @else
                                        bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300
                                    @endif">
                                    {{ $user->rol->descripcion ?? 'Sin rol' }}
                                </span>
                            </div>
                            
                            <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400 mb-3 transition-colors duration-300">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt mr-2 text-gray-400 dark:text-gray-500"></i>
                                    <span>Registrado: {{ $user->created_at->format('d/m/Y') }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-clock mr-2 text-gray-400 dark:text-gray-500"></i>
                                    <span>Última actualización: {{ $user->updated_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                            
                            <div class="flex justify-end space-x-2 pt-3 border-t border-gray-100 dark:border-gray-700">
                                <a href="{{ route('users.edit', $user) }}" 
                                   class="px-3 py-1 bg-yellow-600 hover:bg-yellow-700 dark:bg-yellow-700 dark:hover:bg-yellow-600 text-white rounded text-sm transition-colors duration-300 flex items-center">
                                    <i class="fas fa-edit mr-1 text-xs"></i>Editar
                                </a>
                                @if($user->id !== auth()->id())
                                    <form id="delete-mobile-{{ $user->id }}" 
                                          method="POST" 
                                          action="{{ route('users.destroy', $user) }}" 
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <!-- <button type="button" 
                                                onclick="confirmDelete('delete-mobile-{{ $user->id }}', '{{ $user->name }}')" 
                                                class="px-3 py-1 bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-600 text-white rounded text-sm transition-colors duration-300 flex items-center">
                                            <i class="fas fa-trash mr-1 text-xs"></i>Eliminar
                                        </button> -->
                                    </form>
                                @else
                                    <span class="px-3 py-1 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded text-sm flex items-center cursor-not-allowed">
                                        <i class="fas fa-user mr-1 text-xs"></i>Tú
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500 dark:text-gray-400 transition-colors duration-300">
                            <i class="fas fa-users text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                            <p class="text-lg font-medium mb-2">No hay usuarios registrados</p>
                            <p class="text-sm">Crea el primer usuario usando el botón "Nuevo Usuario"</p>
                        </div>
                    @endforelse
                </div>

                <!-- VISTA PARA DESKTOP - Tabla -->
                <div class="hidden md:block overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                    <table class="w-full min-w-[800px]">
                        <thead class="bg-gray-100 dark:bg-gray-700 transition-colors duration-300">
                            <tr>
                                <th class="p-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">Nombre</th>
                                <th class="p-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">Correo Electrónico</th>
                                <th class="p-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">Rol</th>
                                <th class="p-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">Fecha Registro</th>
                                <th class="p-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">Última Actualización</th>
                                <th class="p-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 transition-colors duration-300">
                            @forelse($users as $user)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-300">
                                    <td class="p-4">
                                        <div class="font-medium text-gray-900 dark:text-gray-100 transition-colors duration-300">{{ $user->name }}</div>
                                    </td>
                                    <td class="p-4 text-gray-900 dark:text-gray-300 transition-colors duration-300">{{ $user->email }}</td>
                                    <td class="p-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium transition-colors duration-300
                                            @if($user->rol_id == 3)
                                                bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300
                                            @elseif(in_array($user->rol_id, [1, 2]))
                                                bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                                            @else
                                                bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300
                                            @endif">
                                            {{ $user->rol->descripcion ?? 'Sin rol' }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-gray-900 dark:text-gray-300 transition-colors duration-300">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="p-4 text-gray-900 dark:text-gray-300 transition-colors duration-300">{{ $user->updated_at->format('d/m/Y H:i') }}</td>
                                    <td class="p-4">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('users.edit', $user) }}" 
                                               class="px-3 py-1 bg-yellow-600 hover:bg-yellow-700 dark:bg-yellow-700 dark:hover:bg-yellow-600 text-white rounded text-sm transition-colors duration-300 flex items-center"
                                               title="Editar usuario">
                                                <i class="fas fa-edit mr-1"></i>Editar
                                            </a>
                                            @if($user->id !== auth()->id())
                                                <form id="delete-{{ $user->id }}" 
                                                      method="POST" 
                                                      action="{{ route('users.destroy', $user) }}" 
                                                      class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <!-- <button type="button" 
                                                            onclick="confirmDelete('delete-{{ $user->id }}', '{{ $user->name }}')" 
                                                            class="px-3 py-1 bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-600 text-white rounded text-sm transition-colors duration-300 flex items-center"
                                                            title="Eliminar usuario">
                                                        <i class="fas fa-trash mr-1"></i>Eliminar
                                                    </button> -->
                                                </form>
                                            @else
                                                <span class="px-3 py-1 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded text-sm flex items-center cursor-not-allowed"
                                                      title="No puedes eliminar tu propia cuenta">
                                                    <i class="fas fa-user mr-1"></i>Tú
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-500 dark:text-gray-400 transition-colors duration-300">
                                        <i class="fas fa-users text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                                        <p class="text-lg font-medium mb-2">No hay usuarios registrados</p>
                                        <p class="text-sm">Crea el primer usuario usando el botón "Nuevo Usuario"</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                @if($users->hasPages())
                    <div class="mt-6">
                        {{ $users->withQueryString()->links() }}
                    </div>
                @endif

                <!-- Estadísticas -->
                <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg border border-blue-200 dark:border-blue-800">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-users text-blue-600 dark:text-blue-400 text-2xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-blue-900 dark:text-blue-300">Total de usuarios</p>
                                    <p class="text-xl sm:text-2xl font-bold text-blue-700 dark:text-blue-400">{{ $users->total() }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg border border-purple-200 dark:border-purple-800">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-user-shield text-purple-600 dark:text-purple-400 text-2xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-purple-900 dark:text-purple-300">Administradores</p>
                                    <p class="text-xl sm:text-2xl font-bold text-purple-700 dark:text-purple-400">
                                        {{ $users->where('rol_id', 3)->count() }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg border border-green-200 dark:border-green-800">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-user-md text-green-600 dark:text-green-400 text-2xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-green-900 dark:text-green-300">Psicólogos/Psicopedagogos</p>
                                    <p class="text-xl sm:text-2xl font-bold text-green-700 dark:text-green-400">
                                        {{ $users->whereIn('rol_id', [1, 2])->count() }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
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

        function confirmDelete(formId, userName) {
            if (confirm(`¿Estás seguro que deseas eliminar al usuario "${userName}"?\nEsta acción no se puede deshacer.`)) {
                document.getElementById(formId).submit();
            }
        }
        
        // Detectar y aplicar el tema automáticamente
        document.addEventListener('DOMContentLoaded', function() {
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
        });

        // En el script de index.blade.php, actualizar la función confirmDelete
function confirmDelete(formId, userName, userEmail) {
    // Crear modal dinámico
    const modalHtml = `
        <div id="dynamicDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-auto transform transition-all">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900 flex items-center justify-center mr-4">
                            <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Confirmar Eliminación</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">¿Estás seguro de eliminar este usuario?</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="bg-red-50 dark:bg-red-900/20 p-4 rounded-lg mb-4 border border-red-200 dark:border-red-800">
                        <div class="flex items-center">
                            <i class="fas fa-user-times text-red-600 dark:text-red-400 text-xl mr-3"></i>
                            <div>
                                <h4 class="font-medium text-red-800 dark:text-red-300">Usuario a eliminar:</h4>
                                <p class="text-red-700 dark:text-red-400 mt-1">${userName} (${userEmail})</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-3 text-sm text-gray-600 dark:text-gray-400 mb-4">
                        <p class="flex items-start">
                            <i class="fas fa-exclamation-circle text-red-500 mr-2 mt-0.5"></i>
                            <span>Esta acción <strong class="text-red-600 dark:text-red-400">no se puede deshacer</strong>.</span>
                        </p>
                    </div>
                </div>
                
                <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex justify-end space-x-3">
                    <button type="button" 
                            onclick="hideDynamicModal()"
                            class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg 
                                   hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300 text-sm">
                        Cancelar
                    </button>
                    <button type="button" 
                            onclick="submitDeleteForm('${formId}')"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-600 
                                   text-white rounded-lg transition-colors duration-300 text-sm flex items-center">
                        <i class="fas fa-trash mr-2"></i>
                        Sí, Eliminar
                    </button>
                </div>
            </div>
        </div>
    `;
    
    // Insertar modal en el DOM
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    document.body.style.overflow = 'hidden';
}

function hideDynamicModal() {
    const modal = document.getElementById('dynamicDeleteModal');
    if (modal) {
        modal.remove();
        document.body.style.overflow = 'auto';
    }
}

function submitDeleteForm(formId) {
    const submitBtn = document.querySelector('#dynamicDeleteModal button[onclick^="submitDeleteForm"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Eliminando...';
    submitBtn.disabled = true;
    
    setTimeout(() => {
        document.getElementById(formId).submit();
    }, 1000);
}
    </script>

    <!-- Agregar Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Estilos para modo oscuro/claro -->
    <style>
        :root {
            color-scheme: light dark;
        }
        
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }
        
        /* Estilos para paginación */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
        }
        
        .pagination .page-item.active .page-link {
            background-color: #4f46e5;
            color: white;
            border-color: #4f46e5;
        }
        
        .dark .pagination .page-item.active .page-link {
            background-color: #6366f1;
            border-color: #6366f1;
        }
        
        .pagination .page-link {
            padding: 0.5rem 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            color: #374151;
            background-color: white;
        }
        
        .dark .pagination .page-link {
            background-color: #374151;
            border-color: #4b5563;
            color: #d1d5db;
        }
        
        .pagination .page-link:hover {
            background-color: #f3f4f6;
        }
        
        .dark .pagination .page-link:hover {
            background-color: #4b5563;
        }
    </style>
</x-app-layout>