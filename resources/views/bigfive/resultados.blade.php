<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados Big Five</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-xl shadow-lg">

    <h2 class="text-3xl font-bold text-center mb-6 text-blue-700">
        Resultados del Test Big Five
    </h2>

    <p class="text-center text-gray-700 mb-8">
        A continuación se muestran tus puntajes en cada uno de los 5 factores de personalidad.
    </p>

    <table class="w-full border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-3 text-left">Factor</th>
                <th class="border p-3 text-center">Puntaje</th>
            </tr>
        </thead>
        <tbody>
            @foreach($puntajes as $factor => $valor)
            <tr>
                <td class="border p-3">{{ $factor }}</td>
                <td class="border p-3 text-center font-semibold">
                    {{ $valor }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-8 text-center">
        <a href="{{ route('alumno.tests') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold">
            Finalizar y volver a mis tests
        </a>
    </div>

</div>

</body>
</html>
