<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMMS-24 - Instrucciones</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="max-w-3xl mx-auto mt-10 bg-white shadow-lg rounded-xl p-8">

        <h2 class="text-3xl font-bold text-center mb-6 text-blue-700">
            Instrucciones del Test TMMS-24
        </h2>

        <p class="mb-4 text-lg text-gray-800">
            El test consta de <strong>24 preguntas</strong> relacionadas con tus emociones.
            Cada pregunta deberá responderse dentro de <strong>1 minuto</strong>. 
            Si el tiempo termina, la respuesta se guardará como <strong>sin contestar </strong> y se pasará a la siguiente pregunta.
        </p>

        <ul class="list-disc ml-6 text-gray-700 text-lg mb-6">
            <li>No podrás regresar a una pregunta anterior.</li>
            <li>Puedes avanzar manualmente si contestas antes del minuto.</li>
            <li>Debes completar todas las preguntas antes de enviar tus respuestas.</li>
            <li>Al finalizar verás un resumen con todas tus respuestas.</li>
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
            <a href="{{ route('tmms24.iniciar', [$alumno->id, $testAsignadoId]) }}"
            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-lg">
    Iniciar Test
</a>

        </div>

    </div>
    
</body>
</html>
