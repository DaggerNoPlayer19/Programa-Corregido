<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Big Five - Resumen (Profesor)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-5xl mx-auto mt-10 bg-white p-8 rounded-xl shadow">

    <h2 class="text-2xl font-bold text-center mb-6 text-blue-700">
        Resumen del Test Big Five - Profesor
    </h2>

    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
        <p class="text-blue-700 font-semibold">
            Profesor: {{ $profesor->nombre ?? 'Nombre no disponible' }}
            @if(isset($profesor->correo))
                <br>Correo: {{ $profesor->correo }}
            @endif
            @if(isset($profesor->departamento))
                <br>Departamento: {{ $profesor->departamento }}
            @endif
        </p>
    </div>

    <table class="w-full border border-gray-300 mb-8">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-4 py-2">#</th>
                <th class="border px-4 py-2">Pregunta</th>
                <th class="border px-4 py-2">Respuesta</th>
            </tr>
        </thead>

       <tbody>
    @foreach ($respuestas as $index => $respuesta)
        <tr class="text-center">
            <!-- Número de la pregunta -->
            <td class="border px-4 py-2 font-semibold">
                {{ $index + 1 }}
            </td>

            <!-- Texto real de la pregunta -->
            <td class="border px-4 py-2 text-left">
                {{ $respuesta->pregunta->enunciado }}
            </td>

            <!-- Respuesta -->
            <td class="border px-4 py-2 font-semibold">
                {{ $respuesta->respuesta ?? 'Sin responder' }}
            </td>
        </tr>
    @endforeach
</tbody>
    </table>

    <form action="{{ route('bigfive.finalizar.profesor') }}" method="POST" class="text-center">
        @csrf
        <button
            class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold">
            Finalizar Test
        </button>
    </form>

</div>

</body>
</html>