<x-app-layout>
    <div class="max-w-5xl mx-auto py-8">

        <h1 class="text-2xl font-bold mb-2">
            Historial del Test {{ strtoupper($test) }}
        </h1>

        <p class="text-gray-600 mb-6">
            Alumno: <strong>{{ $alumno->nombre }} {{ $alumno->apellido_paterno }}</strong>
        </p>

        <div class="bg-white shadow rounded p-6">
            <p class="text-gray-500 italic">
                Aquí se mostrará el historial de intentos del test.
            </p>
        </div>

    </div>
</x-app-layout>
