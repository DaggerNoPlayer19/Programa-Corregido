@php
$multiple = in_array($pregunta->tipo, ['multiple_two_correct']);
@endphp

<div class="space-y-2">

@foreach($pregunta->opciones as $opcion)

    <label class="flex items-center space-x-2 cursor-pointer">
        <input
            type="{{ $multiple ? 'checkbox' : 'radio' }}"
            name="pregunta_{{ $pregunta->id }}"
            value="{{ $opcion->letra }}"
            onchange="guardarRespuesta({{ $pregunta->id }})"
            class="h-4 w-4 text-blue-600"
        >
        <span>
            <strong>{{ $opcion->letra }})</strong>
            {{ $opcion->texto }}
        </span>
    </label>

@endforeach

</div>
