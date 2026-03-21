<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lista de Alumnos - {{ $carrera_nombre ?? 'Todas las Carreras' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #333;
        }
        
        .header .subtitle {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .info {
            margin-bottom: 20px;
            background: #f9f9f9;
            padding: 10px;
            border-radius: 5px;
        }
        
        .info-item {
            margin: 5px 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th {
            background-color: #f2f2f2;
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
            font-weight: bold;
        }
        
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .badge-activo {
            background-color: #d4edda;
            color: #155724;
        }
        
        .badge-inactivo {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .text-center {
            text-align: center;
        }
        
        .total {
            margin-top: 20px;
            padding: 10px;
            background-color: #e9ecef;
            border-radius: 5px;
            font-weight: bold;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Lista de Alumnos</h1>
        <div class="subtitle">
            {{ $carrera_nombre ?? 'Todas las Carreras' }}
        </div>
        <div class="subtitle">
            Generado: {{ now()->format('d/m/Y H:i:s') }}
        </div>
    </div>
    
    <div class="info">
        <div class="info-item"><strong>Fecha de generación:</strong> {{ now()->format('d/m/Y') }}</div>
        <div class="info-item"><strong>Carrera:</strong> {{ $carrera_nombre ?? 'Todas' }}</div>
        <div class="info-item"><strong>Total de alumnos:</strong> {{ $alumnos->count() }}</div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Matrícula</th>
                <th>Nombre Completo</th>
                <th>Correo</th>
                <th>Carrera</th>
                <th class="text-center">Estado</th>
                <th>F. Nacimiento</th>
            </tr>
        </thead>
        <tbody>
            @forelse($alumnos as $index => $alumno)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $alumno->matricula }}</td>
                    <td>
                        {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}, {{ $alumno->nombre }}
                    </td>
                    <td>{{ $alumno->correo }}</td>
                    <td>{{ $alumno->carrera->descripcion ?? 'Sin carrera' }}</td>
                    <td class="text-center">
                        <span class="badge badge-{{ $alumno->estado }}">
                            {{ ucfirst($alumno->estado) }}
                        </span>
                    </td>
                    <td>
                        {{ optional($alumno->fecha_nacimiento)->format('d/m/Y') ?? 'No especificada' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No hay alumnos registrados</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="total">
        Total de registros: {{ $alumnos->count() }}
    </div>
    
    <div class="footer">
        Sistema de Gestión de Alumnos | Página 
        <script type="text/php">
            if (isset($pdf)) {
                $text = "Página {PAGE_NUM} de {PAGE_COUNT}";
                $size = 10;
                $font = $fontMetrics->getFont("Arial");
                $width = $fontMetrics->get_text_width($text, $font, $size) / 2;
                $x = ($pdf->get_width() - $width) / 2;
                $y = $pdf->get_height() - 35;
                $pdf->page_text($x, $y, $text, $font, $size);
            }
        </script>
    </div>
</body>
</html>