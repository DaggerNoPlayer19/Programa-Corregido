<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TMMS-24 - Resumen</title>

    <!-- ✅ Responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-4 sm:mt-10 bg-white p-4 sm:p-8 rounded-xl shadow">

    <h2 class="text-xl sm:text-2xl font-bold text-center mb-6">
        Resumen de Respuestas - TMMS-24
    </h2>

    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
        <p class="text-blue-700 text-sm sm:text-base">
            <strong>Alumno:</strong> 
            {{ $alumno->nombre }} 
            {{ $alumno->apellido_paterno }} 
            {{ $alumno->apellido_materno }}
            @if(isset($alumno->correo))
                <br><strong>Correo:</strong> {{ $alumno->correo }}
            @endif
        </p>
    </div>

    <!-- TABLA RESPONSIVE -->
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-300 text-sm sm:text-base">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border p-2">Pregunta</th>
                    <th class="border p-2">Respuesta</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($respuestas as $r)
                    <tr class="hover:bg-gray-50">
                        <td class="border p-2 text-center font-medium">
                            {{ $r->pregunta_numero }}
                        </td>
                        <td class="border p-2 text-center font-semibold">
                            {{ $r->respuesta ?? 'Sin responder' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- BOTÓN -->
    <form method="POST" action="{{ route('tmms24.finalizar') }}" class="text-center mt-6">
        @csrf
        <button class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold transition duration-200">
            Enviar respuestas
        </button>
    </form>

</div>

</body>
</html>