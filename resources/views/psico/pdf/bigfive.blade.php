<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informe Big Five (Alumno)</title>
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
        .barra-container {
            margin: 10px 0;
        }
        .barra-label {
            font-weight: bold;
            margin-bottom: 4px;
        }
        .barra {
            background: #e5e7eb;
            border-radius: 4px;
            height: 20px;
            position: relative;
        }
        .barra-fill {
            background: #2563eb;
            height: 100%;
            border-radius: 4px;
            text-align: right;
            color: white;
            padding-right: 6px;
            line-height: 20px;
            font-size: 11px;
        }
    </style>
</head>
<body>

<h1>Big Five – Informe Psicológico (Alumno)</h1>

<div class="header-info">
    <div class="info-title">Información del Alumno</div>
    <p>
        <strong>Nombre:</strong> {{ $alumno->nombre }} {{ $alumno->apellido_paterno }}<br>
        <strong>Matrícula:</strong> {{ $alumno->matricula }}<br>
        <strong>Correo:</strong> {{ $alumno->correo }}<br>
        <strong>Fecha aplicación:</strong> 
        @if($intento->finished_at)
            {{ \Carbon\Carbon::parse($intento->finished_at)->format('d/m/Y H:i') }}
        @else
            No finalizado
        @endif<br>
        
    </p>
</div>

<hr>

<h2>Resultados por Rasgo</h2>

<table>
    <thead>
        <tr>
            <th>Rasgo</th>
            <th>Puntaje</th>
            
        </tr>
    </thead>
    <tbody>
        @foreach($resultados as $rasgo => $puntaje)
            @php
                $porcentaje = ($puntaje / 25) * 100;
            @endphp
            <tr>
                <td>{{ $rasgo }}</td>
                <td style="text-align:center; font-weight:bold;">{{ $puntaje }}/25</td>
                
            </tr>
        @endforeach
    </tbody>
</table>

<hr>

<h2>Respuestas del alumno</h2>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Pregunta</th>
            <th>Respuesta</th>
        </tr>
    </thead>
    <tbody>
        @foreach($detallePreguntas as $item)
            <tr>
                <td style="text-align:center; font-weight:bold;">{{ $item['numero'] }}</td>
                <td>{{ $item['texto'] }}</td>
                <td style="text-align:center; font-weight:bold;">{{ $item['respuesta'] }}</td>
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

<div class="footer">
    <p>Informe generado el {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
    <p>Sistema de Evaluación Psicológica - Universidad Politecnica de Texcoco</p>
</div>

</body>
</html>
