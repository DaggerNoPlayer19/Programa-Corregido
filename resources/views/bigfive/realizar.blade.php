<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Big Five - Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded-xl shadow">

    <!-- CONTADOR POR PREGUNTA -->
    <div class="text-right text-red-600 font-bold text-lg mb-4">
        Tiempo pregunta: <span id="timer">60</span> s
    </div>

    <h3 class="text-lg font-semibold mb-6">
        Pregunta {{ $numero }}
    </h3>

    <!-- PREGUNTA -->
    <p class="text-xl mb-8 font-medium">
        {{ $pregunta->enunciado }}
    </p>

    <!-- FORMULARIO -->
    <form id="formPregunta"
          action="{{ route('bigfive.guardarRespuesta') }}"
          method="POST">
        @csrf

        <input type="hidden" name="test_id" value="{{ $test->id }}">
        <input type="hidden" name="alumno_id" value="{{ $test->alumno_id }}">
        <input type="hidden" name="pregunta_id" value="{{ $pregunta->id }}">
        <input type="hidden" name="numero" value="{{ $numero }}">

        <div class="space-y-3 mb-6">
            @for($i = 1; $i <= 5; $i++)
                <label class="flex items-center space-x-2">
                    <input type="radio" name="respuesta" value="{{ $i }}" class="form-radio">
                    <span>{{ $i }}</span>
                </label>
            @endfor
        </div>

        <div class="flex justify-end">
            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                Siguiente
            </button>
        </div>
    </form>
</div>

<script>
let tiempo = 60;
let timerSpan = document.getElementById('timer');
let form = document.getElementById('formPregunta');

let intervalo = setInterval(() => {
    tiempo--;
    timerSpan.textContent = tiempo;

    if (tiempo <= 0) {
        clearInterval(intervalo);

        // Si no respondió, se envía sin respuesta (null)
        form.submit();
    }
}, 1000);

// 🔒 Bloquear botón atrás
history.pushState(null, null, location.href);
window.onpopstate = () => history.go(1);
</script>

</body>
</html>
