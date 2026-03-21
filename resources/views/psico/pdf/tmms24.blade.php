<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informe TMMS-24 (Alumno)</title>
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
            font-size: 11px;
        }
        th {
            background-color: #f0f0f0;
        }
        .header-info {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #f9f9f9;
        }
        .info-title {
            font-weight: bold;
            color: #2c5282;
            margin-bottom: 5px;
        }
        .interpretacion {
            font-style: italic;
            color: #555;
        }
        .nota-genero {
            font-size: 10px;
            color: #666;
            font-style: italic;
            margin-top: 3px;
        }
    </style>
</head>
<body>

<h1>TMMS-24 – Informe Psicológico (Alumno)</h1>

<div class="header-info">
    <div class="info-title">Información del Alumno</div>
    <p>
        <strong>Nombre:</strong> {{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}<br>
        <strong>Matrícula:</strong> {{ $alumno->matricula }}<br>
        <strong>Correo:</strong> {{ $alumno->correo }}<br>
        <strong>Fecha aplicación:</strong> 
        @if($intento->finished_at)
            {{ \Carbon\Carbon::parse($intento->finished_at)->format('d/m/Y') }}
        @else
            No finalizado
        @endif<br>

        <!-- Interpretación por género -->
        <strong>Interpretación basada en:</strong> 
        <span class="{{ $generoVisualizacion == 'hombre' ? 'genero-hombre' : 'genero-mujer' }}">
            {{ ucfirst($generoVisualizacion) }}
        </span><br>

        @if(isset($alumno->sexo) && $generoVisualizacion != $alumno->sexo)
            <span class="nota-genero">
                (Alumno registrado como: {{ ucfirst($alumno->sexo) }})
            </span><br>
        @endif
    </p>
</div>

<hr>

<h2>Puntajes por Factor</h2>

<table>
    <thead>
        <tr>
            <th>Factor</th>
            <th>Puntaje</th>
            <th>Interpretación</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Percepción emocional</td>
            <td>{{ $percepcion }}</td>
            <td class="interpretacion">{{ $interpretacion['percepcion'] }}</td>
        </tr>
        <tr>
            <td>Comprensión emocional</td>
            <td>{{ $comprension }}</td>
            <td class="interpretacion">{{ $interpretacion['comprension'] }}</td>
        </tr>
        <tr>
            <td>Regulación emocional</td>
            <td>{{ $regulacion }}</td>
            <td class="interpretacion">{{ $interpretacion['regulacion'] }}</td>
        </tr>
    </tbody>
</table>

<hr>

<h2>Respuestas del Alumno</h2>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Pregunta</th>
            <th>Respuesta</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($preguntas as $p)
            <tr>
                <td style="text-align:center; font-weight:bold;">{{ $p['numero'] }}</td>
                <td>{{ $p['texto'] }}</td>
                <td style="text-align:center; font-weight:bold;">
                    {{ $p['respuesta'] > 0 ? $p['respuesta'] : 'Sin contestar' }}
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

<hr>

<div style="margin-top: 20px; text-align: center; font-size: 10px; color: #666;">
    <p>Informe generado el {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
    <p>Sistema de Evaluación Psicológica - Universidad Politecnica de Texcoco</p>
</div>

</body>
</html>
