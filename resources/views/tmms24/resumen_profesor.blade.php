<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TMMS-24 - Resumen (Profesor)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-xl shadow">

    <h2 class="text-2xl font-bold text-center mb-2">
        Resumen de Respuestas – TMMS-24 (Profesor)
    </h2>

    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
        <p class="text-blue-700 font-semibold">
            Profesor: {{ $profesor->nombre ?? 'Nombre no disponible' }}
            @if(isset($profesor->correo))
                <br>Correo: {{ $profesor->correo }}
            @endif
        </p>
    </div>

    <p class="text-center text-gray-600 mb-6">
        Has finalizado el cuestionario. Revisa tus respuestas antes de enviarlas definitivamente.
    </p>

    <div class="overflow-x-auto">
        <table class="w-full border border-gray-300">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border p-2 text-center">Pregunta</th>
                    <th class="border p-2 text-center">Respuesta</th>
                    <th class="border p-2 text-center">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($respuestas as $r)
                    <tr class="text-center">
                        <td class="border p-2">
                            {{ $r->pregunta_numero }}
                        </td>

                        <td class="border p-2 font-semibold">
                            {{ $r->respuesta ?? '—' }}
                        </td>

                        <td class="border p-2">
                            @if ($r->respuesta === null)
                                <span class="text-red-600 font-semibold">
                                    Sin responder
                                </span>
                            @else
                                <span class="text-green-600 font-semibold">
                                    Respondida
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- ACCIÓN FINAL -->
    <form
        method="POST"
        action="{{ route('tmms24.finalizar.profesor') }}"
        class="text-center mt-8"
        onsubmit="this.querySelector('button').disabled = true"
    >
        @csrf

        <button
            class="bg-green-600 hover:bg-green-700 text-white px-10 py-3 rounded-lg font-semibold text-lg"
        >
            Finalizar y guardar respuestas
        </button>
    </form>

</div>

</body>
</html>