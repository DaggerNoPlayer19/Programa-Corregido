<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TMMS-24 - Pregunta {{ $pregunta->numero }} (Profesor)</title>

    <!-- ✅ META VIEWPORT PARA DISPOSITIVOS MÓVILES -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-3xl mx-auto mt-4 sm:mt-10 bg-white p-4 sm:p-8 rounded-xl shadow">

    <!-- CONTADOR -->
    <div class="text-right text-red-600 font-bold text-base sm:text-lg mb-4">
        Tiempo restante: <span id="timer">60</span> s
    </div>

    <h2 class="text-lg sm:text-xl font-bold mb-4">
        Pregunta {{ $pregunta->numero }} de 24
    </h2>

    <p class="text-base sm:text-lg mb-6">
        {{ $pregunta->texto }}
    </p>

    <!-- ESCALA -->
    <div class="bg-gray-100 border border-gray-300 rounded-lg p-4 mb-6 text-sm text-gray-700">
        <p class="font-semibold mb-2 text-center">Escala de respuesta</p>
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-2 text-center">
            <div><strong>1</strong><br>Nada de acuerdo</div>
            <div><strong>2</strong><br>Algo de acuerdo</div>
            <div><strong>3</strong><br>Bastante de acuerdo</div>
            <div><strong>4</strong><br>Muy de acuerdo</div>
            <div><strong>5</strong><br>Totalmente de acuerdo</div>
        </div>
    </div>

    <!-- FORMULARIO -->
    <form id="respuestaForm" method="POST" action="{{ route('tmms24.responder.profesor') }}">
        @csrf

        <input type="hidden" name="numero" value="{{ $pregunta->numero }}">

        <!-- OPCIONES -->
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
                    <span class="text-base sm:text-lg font-medium">{{ $i }}</span>
                </label>
            @endfor
        </div>

        <button type="submit" class="hidden">Enviar</button>
    </form>

</div>

<script>
let tiempo = 60;
let enviado = false;
const timerSpan = document.getElementById('timer');

// 👉 Enviar al seleccionar respuesta
function enviarRespuesta() {
    if (enviado) return;
    enviado = true;
    clearInterval(intervalo);
    document.getElementById('respuestaForm').submit();
}

// ⏱️ Temporizador
let intervalo = setInterval(() => {
    tiempo--;
    timerSpan.innerText = tiempo;

    if (tiempo <= 0) {
        clearInterval(intervalo);
        if (!enviado) {
            enviado = true;
            document.getElementById('respuestaForm').submit();
        }
    }
}, 1000);

// 🔒 Bloquear botón atrás
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};

// 🔒 Finalizar si se cierra la pestaña
window.addEventListener("beforeunload", function () {
    navigator.sendBeacon("{{ route('tmms24.finalizar.profesor') }}");
});
</script>

</body>
</html>