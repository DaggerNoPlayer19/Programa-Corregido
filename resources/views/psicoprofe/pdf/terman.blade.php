<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informe Terman - Profesor {{ $profesor->nombre }} {{ $profesor->apellido_paterno }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h1, h2 {
            margin-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #444;
            padding: 5px;
        }
        th {
            background-color: #f0f0f0;
        }
        
        .nota {
            font-size: 10px;
            color: #666;
            margin-top: 5px;
            font-style: italic;
        }
        hr {
            border: 1px solid #ddd;
        }
        .footer {
            text-align: center;
            font-size: 10px;
            color: #666;
            margin-top: 20px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
    </style>
</head>

<body>

<h1>Terman – Informe Psicológico (Profesor)</h1>

<div class="header-info">
    <H2>Información del Profesor</H2>
    <table style="border: none; margin-bottom: 0; background-color: transparent;">
        <tr>
            <td style="border: none; width: 25%;"><strong>Nombre completo:</strong></td>
            <td style="border: none;">{{ $profesor->nombre }} {{ $profesor->apellido_paterno }} {{ $profesor->apellido_materno }}</td>
            <td style="border: none; width: 25%;"><strong>N° Empleado:</strong></td>
            <td style="border: none;">{{ $profesor->numero_empleado }}</td>
        </tr>
        <tr>
            <td style="border: none;"><strong>Correo:</strong></td>
            <td style="border: none;">{{ $profesor->correo }}</td>
            <td style="border: none;"><strong>Fecha aplicación:</strong></td>
            <td style="border: none;">{{ $intento->finished_at ? \Carbon\Carbon::parse($intento->finished_at)->format('d/m/Y H:i') : 'No finalizado' }}</td>
        </tr>
        @if(isset($profesor->fecha_nacimiento))
        <tr>
            <td style="border: none;"><strong>Fecha nacimiento:</strong></td>
            <td style="border: none;">{{ \Carbon\Carbon::parse($profesor->fecha_nacimiento)->format('d/m/Y') }}</td>
            <td style="border: none;"><strong>Edad:</strong></td>
            <td style="border: none;">{{ \Carbon\Carbon::parse($profesor->fecha_nacimiento)->age }} años</td>
        </tr>
        @endif
    </table>
</div>

<!-- RESULTADOS GENERALES -->
<h2> Resultados Generales</h2>
<div class="resultados-generales">
    <div class="resultado-item">
        <span class="resultado-label">Puntaje Total</span>
        <strong>{{ $puntajeTotal }}</strong>
    </div>
    <div class="resultado-item">
        <span class="resultado-label">Edad Mental</span>
        <strong>{{ $edadMental }} meses</strong>
        <span style="font-size: 8px;">({{ round($edadMental/12, 1) }} años)</span>
    </div>
    <div class="resultado-item">
        <span class="resultado-label">Cociente Intelectual (Ci)</span>
        <strong>{{ $ci }}</strong>
    </div>
    <div class="resultado-item">
        <span class="resultado-label">Diagnóstico</span>
        <strong class="diagnostico-ci">{{ $diagnosticoCI }}</strong>
    </div>
</div>

<!-- GRÁFICA -->
@if(isset($graficaPath) && file_exists($graficaPath))
    <h2> GRÁFICA DE DESEMPEÑO POR SERIE</h2>
    <div class="grafica-container">
        <img src="{{ $graficaPath }}" class="grafica" alt="Gráfica de resultados Terman">
    </div>
@endif

<!-- RESULTADOS POR SERIE -->
<h2> Resultados Por Serie</h2>
<table>
    <thead>
        <tr>
            <th>Serie</th>
            <th>Puntaje</th>
            <th>Aciertos</th>
            <th>% Eficiencia</th>
            <th>Rango</th>
            <th>Interpretación</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($resultados as $serie => $data)
            <tr class="{{ $data['interpretacion'] == 'ALTA' ? 'serie-alta' : 'serie-baja' }}">
                <td style="font-weight: bold; text-align: center;">{{ $serie }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $data['puntaje'] }}</td>
                <td style="text-align: center;">{{ $data['aciertos'] }}/{{ $data['total'] }}</td>
                <td style="text-align: center;">{{ $data['porcentaje_eficiencia'] }}%</td>
                <td style="text-align: center;">
                    <span class="rango-badge 
                        @if(str_contains($data['rango'], 'ALTO') || str_contains($data['rango'], 'SUPERIOR')) rango-alto
                        @elseif(str_contains($data['rango'], 'PROMEDIO')) rango-promedio
                        @else rango-bajo @endif">
                        {{ $data['rango'] }}
                    </span>
                </td>
                <td>{{ $data['interpretacion'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- DESCRIPCIONES DE LAS SERIES -->
<h2> Descripcion de las Series</h2>
<table>
    <thead>
        <tr>
            <th style="width: 10%;">Serie</th>
            <th>Descripción</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($resultados as $serie => $data)
            <tr>
                <td style="text-align: center; font-weight: bold;">{{ $serie }}</td>
                <td>{{ $data['descripcion'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>


<!-- RESPUESTAS DETALLADAS -->
<h2>RESPUESTAS DEL PROFESOR</h2>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Serie</th>
            <th>Pregunta</th>
            <th>Respuesta</th>
            <th>Correcta</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($detallePreguntas as $pregunta)
            <tr>
                <td style="text-align: center;">{{ $pregunta['numero'] }}</td>
                <td style="text-align: center;">{{ $pregunta['serie'] }}</td>
                <td>{{ $pregunta['texto'] }}</td>
                <td style="text-align: center;">{{ $pregunta['respuesta'] }}</td>
                <td style="text-align: center;">{{ $pregunta['correcta'] }}</td>
                <td style="text-align: center;">
                    @if($pregunta['es_correcta'])
                        <span class="correcto">✓ CORRECTO</span>
                    @else
                        <span class="incorrecto">✗ INCORRECTO</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- FIRMAS -->
<table style="margin-top: 30px; border: none;">
    <tr>
        <td style="border: none; width: 50%; text-align: center;">
            _______________________________<br>
            <strong>Evaluador</strong>
        </td>

    </tr>
</table>

<div class="footer">
    <p>Informe generado el {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
    <p>Sistema de Evaluación Psicológica - Universidad</p>
</div>

</body>
</html>