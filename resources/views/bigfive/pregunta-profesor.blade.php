<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Big Five - Pregunta {{ $numero }} (Profesor)</title>

    <!-- ✅ META VIEWPORT PARA DISPOSITIVOS MÓVILES -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-3xl mx-auto mt-4 sm:mt-10 bg-white p-4 sm:p-8 rounded-xl shadow-lg">

    <!-- CONTADOR -->
    <div class="text-right text-red-600 font-bold text-base sm:text-lg mb-4">
        Tiempo restante: <span id="timer">60</span> s
    </div>

    <h2 class="text-lg sm:text-xl font-semibold mb-6">
        Pregunta {{ $numero }} de 25
    </h2>

    <!-- TEXTO DE LA PREGUNTA -->
    <p class="text-base sm:text-lg mb-6">
        {{ $pregunta->enunciado }}
    </p>

    <!-- ESCALA -->
    <div class="bg-gray-100 border border-gray-300 rounded-lg p-4 mb-6 text-sm text-gray-700">
        <p class="font-semibold mb-2 text-center">
            Escala de respuesta
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-2 text-center">
            <div><strong>5</strong><br>Muy de acuerdo</div>
            <div><strong>4</strong><br>De acuerdo</div>
            <div><strong>3</strong><br>Moderado</div>
            <div><strong>2</strong><br>En desacuerdo</div>
            <div><strong>1</strong><br>Muy en desacuerdo</div>
        </div>
    </div>

    <!-- FORMULARIO -->
    <form id="formRespuesta" method="POST" action="{{ route('bigfive.responder.profesor') }}">
        @csrf

        <input type="hidden" name="numero" value="{{ $numero }}">

        <div class="space-y-3 mb-6">
            @for ($i = 1; $i <= 5; $i++)
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input
                        type="radio"
                        name="respuesta"
                        value="{{ $i }}"
                        class="form-radio h-5 w-5 text-blue-600"
                        onchange="enviarRespuesta()"
                    >
                    <span class="text-base sm:text-lg">{{ $i }}</span>
                </label>
            @endfor
        </div>

        <button type="submit" class="hidden">Enviar</button>
    </form>

</div>

<script>
let tiempo = 60;
let timer = document.getElementById('timer');
let enviado = false;

// Enviar al seleccionar respuesta
function enviarRespuesta() {
    if (enviado) return;
    enviado = true;
    clearInterval(intervalo);
    document.getElementById('formRespuesta').submit();
}

// Temporizador
let intervalo = setInterval(() => {
    tiempo--;
    timer.textContent = tiempo;

    if (tiempo <= 0) {
        clearInterval(intervalo);
        if (!enviado) {
            enviado = true;
            document.getElementById('formRespuesta').submit();
        }
    }
}, 1000);

// 🔒 Bloquear botón atrás
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};
</script>

</body>
</html>