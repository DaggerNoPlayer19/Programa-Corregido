<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Terman – Instrucciones</title>

    <!-- VISTA PARA MÓVIL -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-3xl mx-auto mt-4 sm:mt-10 bg-white p-4 sm:p-8 rounded-xl shadow">

    <h1 class="text-xl sm:text-2xl font-bold text-center mb-6 ">
        Instrucciones del Test Terman
    </h1>

    <p class="mb-4 text-gray-800 text-sm sm:text-base">
        Este test evalúa diferentes habilidades cognitivas mediante una serie de ejercicios
        organizados en <strong>10 series</strong>.
    </p>

    <ul class="list-disc ml-6 mb-6 text-gray-700 text-sm sm:text-base">
        <li>El tiempo es <strong>global</strong> para todo el test.</li>
        <li>Cada serie tiene una forma distinta de responder.</li>
        <li>Las preguntas no contestadas se registrarán como <strong>sin respuesta</strong>.</li>
        <li>No puedes pausar el test una vez iniciado.</li>
    </ul>

    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
        <p class="text-blue-700 text-sm sm:text-base">
            <strong>Alumno:</strong> {{ $alumno->nombre}} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}
            @if(isset($alumno->correo))
                <br><strong>Correo:</strong> {{ $alumno->correo }}
            @endif
        </p>
    </div>

    <form action="{{ route('terman.iniciar') }}" method="POST" class="text-center">
        @csrf
        <input type="hidden" name="alumno_id" value="{{ $alumno->id }}">

        <button
            class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition duration-200">
            Iniciar Test
        </button>
    </form>

</div>

</body>
</html>