@if(session('success'))
  <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
@endif

@if($errors->any())
  <div class="mb-4 p-3 bg-red-50 text-red-800 rounded">
    <ul class="list-disc pl-5">
      @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
  </div>
@endif

<x-app-layout>
    @php $hideSidebar = Route::is('profile.edit'); @endphp

    <div class="flex">
        @unless($hideSidebar)
            <x-sidebar />
        @endunless

        <main class="ml-64 flex-1 p-6 bg-gray-100">
            <div class="bg-white p-6 rounded shadow">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Crear Alumno</h2>
                    <a href="{{ route('psico.index') }}" class="text-sm text-gray-600">Volver</a>
                </div>

                {{-- form: POST hacia alumnos.store --}}
                <form method="POST" action="{{ route('alumnos.store') }}">
                    @include('psico._form') {{-- aquí ya está @csrf y el botón Guardar --}}
                </form>
            </div>
        </main>
    </div>
</x-app-layout> 
