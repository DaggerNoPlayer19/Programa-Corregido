<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Big Five - Instrucciones</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="max-w-3xl mx-auto mt-10 bg-white shadow-lg rounded-xl p-8">

        <h2 class="text-3xl font-bold text-center mb-6 text-blue-700">
            Instrucciones del Test Big Five
        </h2>

        <p class="mb-4 text-lg text-gray-800">
            El test <strong>Big Five</strong> evalúa cinco grandes factores de la personalidad:
            apertura, responsabilidad, extraversión, amabilidad y estabilidad emocional.
        </p>

        <ul class="list-disc ml-6 text-gray-700 text-lg mb-6">
            <li>No existen respuestas correctas o incorrectas.</li>
            <li>Responde con sinceridad según tu forma de ser.</li>
            <li>Selecciona la opción que mejor te describa.</li>
            <li>Debes responder todas las preguntas para finalizar.</li>
        </ul>

        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
            <p class="text-blue-700">
                <strong>Alumno:</strong> {{ $alumno->nombre}} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}
                @if(isset($alumno->correo))
                    <br><strong>Correo:</strong> {{ $alumno->correo }}
                @endif
            </p>
        </div>

        <p class="text-center text-gray-900 font-semibold mb-8">
            Cuando estés listo, presiona el siguiente botón para comenzar.
        </p>

        <div class="text-center">
    <a href="{{ route('bigfive.iniciar', [$alumno->id, $testAsignadoId]) }}"
       class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-lg">
        Iniciar Test
    </a>
</div>

</div>
    </div>

</body>
</html>
