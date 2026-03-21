<x-app-layout>
    @php $hideSidebar = Route::is('profile.edit'); @endphp

    <div class="flex">
        @unless($hideSidebar)
            <x-sidebar />
        @endunless

        <main class="ml-64 flex-1 p-6 bg-gray-100">
            <div class="bg-white p-6 rounded shadow">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Editar Alumno</h2>
                    <a href="{{ route('psico.index') }}" class="px-3 py-1 bg-gray-500 text-white rounded">Volver</a>         
                    <!-- <a href="{{ route('alumnos.index') }}" class="text-sm text-gray-600">Volver</a> -->
                </div>

                {{-- form: POST + method spoofing PUT hacia alumnos.update --}}
                <form method="POST" action="{{ route('alumnos.update', $alumno) }}">
                    @method('PUT') {{-- necesario para que Laravel entienda que es update --}}
                    @include('psico._form')
                </form>
            </div>
        </main>
    </div>
</x-app-layout>
