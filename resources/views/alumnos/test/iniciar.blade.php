<h2>Test {{ $test_numero }}</h2>

<form action="{{ route('alumno.test.guardar', $test_numero) }}" method="POST">
    @csrf

    @foreach($preguntas as $p)
        <div class="mb-4">
            <p>{{ $p->pregunta }}</p>

            @foreach(['A','B','C','D'] as $op)
                <label>
                    <input type="radio" name="respuesta[{{ $p->id }}]" value="{{ $op }}">
                    {{ $p['opcion_'.$op] }}
                </label><br>
            @endforeach
        </div>
    @endforeach

    <button class="bg-blue-600 text-white px-4 py-2 rounded" type="submit">
        Enviar respuestas
    </button>
</form>
