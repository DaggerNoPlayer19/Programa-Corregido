<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Test Terman</title>

    <!-- ✅ META VIEWPORT PARA MÓVIL -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-3xl mx-auto mt-4 sm:mt-6 bg-white p-4 sm:p-8 rounded-xl shadow">

    {{-- TIMER --}}
    <div class="text-right font-bold text-red-600 text-base sm:text-lg mb-4" id="timer"></div>

    <h1 class="text-xl sm:text-2xl font-bold mb-4 text-center text-blue-700">
        Test Terman
    </h1>

    <div id="contenedor-pregunta"></div>

</div>

<script>
const instrucciones = {
    "I": "Ponga en la hoja de respuestas la letra correspondiente a la palabra que complete correctamente la oración.",
    "II": "Ponga en la hoja de respuestas la letra correspondiente a la palabra que complete la oración.",
    "III": "Cuando las dos palabras signifiquen lo mismo, ponga la letra (i); cuando signifiquen lo opuesto, ponga la letra (o).",
    "IV": "Anote las letras correspondientes a las dos palabras que indican algo que SIEMPRE TIENE el sujeto. Seleccione solamente dos.",
    "V": "Encuentre las respuestas lo más pronto posible.",
    "VI": "Anote la contestación correcta como lo muestran los ejemplos.",
    "VII": "Seleccione la palabra correcta según la analogía.",
    "VIII": "Ordene la oración. Si es verdadera marque V (a), si es falsa marque F (b).",
    "IX": "Ponga la letra de la palabra que no corresponda con las demás del renglón.",
    "X": "Procure encontrar la forma de la serie y escriba los dos números que faltan."
};

const preguntas = @json($preguntas);

const ordenSeries = ["I","II","III","IV","V","VI","VII","VIII","IX","X"];

let lista = [];

ordenSeries.forEach(serie => {
    if (preguntas[serie]) {
        preguntas[serie].forEach(p => {
            p.serie = serie;
            lista.push(p);
        });
    }
});

let index = 0;
const contenedor = document.getElementById('contenedor-pregunta');

function renderPregunta() {
    if (index >= lista.length) {
        window.location.href = "{{ route('terman.finalizar', $test->id) }}";
        return;
    }

    const p = lista[index];
    let opcionesHTML = "";

    p.opciones.forEach(op => {
        let tipo = (p.serie === "IV") ? "checkbox" : "radio";

        opcionesHTML += `
            <label class="block mb-2 cursor-pointer text-sm sm:text-base">
                <input type="${tipo}" name="respuesta" value="${op.letra}" onchange="guardarRespuesta(${p.id}, '${p.serie}')">
                <strong>${op.letra})</strong> ${op.texto}
            </label>
        `;
    });

    contenedor.innerHTML = `
        <div class="mb-4 bg-yellow-100 p-3 rounded text-sm sm:text-base">
            <strong>SERIE ${p.serie}</strong><br>
            ${instrucciones[p.serie]}
        </div>

        <div class="border p-4 rounded">
            <p class="font-semibold mb-4 text-sm sm:text-base">${p.texto}</p>
            ${opcionesHTML}
        </div>
    `;
}

function guardarRespuesta(preguntaId, serie) {
    let seleccionados = document.querySelectorAll('input[name="respuesta"]:checked');
    
    if (serie === "IV") {
        if (seleccionados.length < 2) return;
        
        if (seleccionados.length > 2) {
            alert("Debe seleccionar solo 2 opciones");
            seleccionados[seleccionados.length - 1].checked = false;
            return;
        }
    } else {
        if (seleccionados.length === 0) return;

        if (seleccionados.length > 1) {
            alert("Debe seleccionar solo 1 opción");
            return;
        }
    }

    let valores = Array.from(seleccionados).map(i => i.value).join(",");

    fetch("/terman/guardar-respuesta", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            test_id: {{ $test->id }},
            alumno_id: {{ $test->alumno_id }},
            pregunta_id: preguntaId,
            respuesta: valores
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.ok) {
            seleccionados.forEach(input => input.checked = false);
            index++;
            renderPregunta();
        }
    })
    .catch(error => {
        index++;
        renderPregunta();
    });
}

window.onbeforeunload = function () {
    return "Si recargas la página perderás tu progreso.";
};

let tiempo = {{ $restante }};
setInterval(() => {
    tiempo--;

    let min = Math.floor(tiempo / 60);
    let sec = tiempo % 60;

    document.getElementById('timer').innerText =
        `Tiempo restante: ${min}:${sec.toString().padStart(2,'0')}`;

    if (tiempo <= 0) {
        window.location.href = "{{ route('terman.finalizar', $test->id) }}";
    }
}, 1000);

renderPregunta();
</script>

</body>
</html>