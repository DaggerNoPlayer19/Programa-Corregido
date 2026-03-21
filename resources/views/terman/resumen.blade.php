<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen Test Terman</title>

    <!-- ✅ META VIEWPORT -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-6xl mx-auto mt-4 sm:mt-10 bg-white p-4 sm:p-8 rounded-xl shadow-lg">

    <h2 class="text-2xl sm:text-3xl font-bold text-center mb-6 text-blue-700">
        Resumen del Test Terman
    </h2>

    <p class="text-center text-gray-700 mb-8 text-sm sm:text-base">
        A continuación se muestran todas tus respuestas.  
        Las preguntas no contestadas aparecen como <strong>“Sin responder”</strong>.
    </p>

    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
        <p class="text-blue-700 text-sm sm:text-base">
            <strong>Alumno:</strong> {{ $alumno->nombre}} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}
            @if(isset($alumno->correo))
                <br><strong>Correo:</strong> {{ $alumno->correo }}
            @endif
        </p>
    </div>

    <!-- TABLA -->
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-300 text-sm sm:text-base">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border px-2 sm:px-4 py-2 text-center">#</th>
                    <th class="border px-2 sm:px-4 py-2 text-center">Serie</th>
                    <th class="border px-2 sm:px-4 py-2">Pregunta</th>
                    <th class="border px-2 sm:px-4 py-2 text-center">Respuesta</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($respuestas as $index => $respuesta)
                    <tr class="hover:bg-gray-50">

                        <td class="border px-2 sm:px-4 py-2 text-center font-semibold">
                            {{ $index + 1 }}
                        </td>

                        <td class="border px-2 sm:px-4 py-2 text-center">
                            {{ $respuesta->pregunta->serie }}
                        </td>

                        <td class="border px-2 sm:px-4 py-2">
                            {{ $respuesta->pregunta->texto }}
                        </td>

                        <td class="border px-2 sm:px-4 py-2 text-center font-semibold">
                            {{ $respuesta->respuesta ?? 'Sin responder' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-600">
                            No se encontraron respuestas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- BOTÓN FINALIZAR -->
    <div class="text-center mt-8">
        <a href="{{ route('alumno.tests') }}"
           class="w-full sm:w-auto inline-block bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold transition duration-200">
            Finalizar Test
        </a>
    </div>

</div>

</body>
</html>