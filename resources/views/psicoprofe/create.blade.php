<x-app-layout>
    @php
        $hideSidebar = Route::is('profile.edit') || Route::is('user.edit') || Route::is('profile.update');
    @endphp

    <div class="flex">
        @unless($hideSidebar)
            <x-sidebar />
        @endunless
        
        <main class="ml-0 lg:ml-64 flex-1 p-3 sm:p-4 md:p-6 bg-gray-100 transition-all duration-300">
            <div class="bg-white p-3 sm:p-4 md:p-6 rounded shadow">
                <!-- Header Responsive -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800">Crear Profesor</h2>
                    <a href="{{ route('psicoprofe.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors text-sm flex items-center w-full sm:w-auto justify-center">
                        <i class="fas fa-arrow-left mr-2"></i>Volver
                    </a>
                </div>

                {{-- form: POST hacia profesores.store --}}
                <form method="POST" action="{{ route('profesores.store') }}">
                    @include('psicoprofe._form') {{-- aquí ya está @csrf y el botón Guardar --}}
                </form>
            </div>
        </main>
    </div>

    <!-- Agregar Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</x-app-layout>