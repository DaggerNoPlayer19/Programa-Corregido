<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informe TMMS-24 (Profesor)</title>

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

<h1>TMMS-24 – Informe Psicológico (Profesor)</h1>

<div class="header-info">
    <div class="info-title">Información del Profesor</div>
    <p>
        <strong>Nombre:</strong> {{ $profesor->nombre }} {{ $profesor->apellido_paterno }} {{ $profesor->apellido_materno }}<br>
        <strong>N° Empleado:</strong> {{ $profesor->numero_empleado }}<br>
        <strong>Departamento:</strong> {{ $profesor->departamento ?? 'No especificado' }}<br>
        
        <!-- NUEVO: Apartado de género -->
        <strong>Interpretación basada en:</strong> 
        <span class="genero-badge {{ $generoVisualizacion == 'hombre' ? 'genero-hombre' : 'genero-mujer' }}">
            {{ ucfirst($generoVisualizacion) }}
        </span><br>
        
        @if(isset($profesor->sexo) && $generoVisualizacion != $profesor->sexo)
            <span class="nota-genero">
                (Profesor registrado como: {{ ucfirst($profesor->sexo) }})
            </span><br>
        @endif
        
        <strong>Fecha aplicación:</strong> 
        @if($intento->finished_at)
            {{ \Carbon\Carbon::parse($intento->finished_at)->format('d/m/Y') }}
        @else
            No finalizado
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



<h2>Respuestas del Profesor</h2>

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
                    {{ $p['respuesta'] ?: '—' }}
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