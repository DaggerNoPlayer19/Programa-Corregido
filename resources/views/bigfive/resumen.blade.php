<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Big Five - Resumen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-5xl mx-auto mt-10 bg-white p-8 rounded-xl shadow">

    <h2 class="text-2xl font-bold text-center mb-6 text-blue-700">
        Resumen del Test Big Five
    </h2>

    <table class="w-full border border-gray-300 mb-8">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-4 py-2">#</th>
                <th class="border px-4 py-2">Pregunta</th>
                <th class="border px-4 py-2">Respuesta</th>
            </tr>
        </thead>

       <tbody>
    @foreach ($respuestas as $index => $r)
<tr>
    <td class="border p-2 text-center">
        {{ $index + 1 }}
    </td>
    <td class="border p-2 text-center">
        {{ $r->respuesta ?? 'Sin responder' }}
    </td>
</tr>
@endforeach

</tbody>
    </table>

    <form action="{{ route('bigfive.finalizar') }}" method="GET" class="text-center">
    <button
        class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold">
        Finalizar Test
    </button>
</form>


</div>

</body>
</html>

