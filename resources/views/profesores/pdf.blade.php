<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lista de Profesores - Sistema de Gestión</title>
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
            text-align: center;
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
        
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Lista de Profesores</h1>
        <div class="subtitle">
            Sistema de Gestión Académica
        </div>
        <div class="subtitle">
            Generado: {{ now()->format('d/m/Y H:i:s') }}
        </div>
    </div>
    
    <div class="info">
        <div class="info-item"><strong>Fecha de generación:</strong> {{ now()->format('d/m/Y') }}</div>
        @if($filtro_numero_empleado)
            <div class="info-item"><strong>Filtrado por:</strong> Número de empleado que contiene "{{ $filtro_numero_empleado }}"</div>
        @endif
        <div class="info-item"><strong>Total de profesores:</strong> {{ $profesores->count() }}</div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Núm. Empleado</th>
                <th>Nombre Completo</th>
                <th>Correo Electrónico</th>
                <th class="text-center">Estado</th>
                <th>Fecha de Nacimiento</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($profesores as $index => $profesor)
                <tr>
                    <td class="text-right">{{ $index + 1 }}</td>
                    <td>{{ $profesor->numero_empleado }}</td>
                    <td>
                        {{ $profesor->apellido_paterno }} {{ $profesor->apellido_materno }}, {{ $profesor->nombre }}
                    </td>
                    <td>{{ $profesor->correo }}</td>
                    <td class="text-center">
                        <span class="badge badge-{{ $profesor->estado }}">
                            {{ ucfirst($profesor->estado) }}
                        </span>
                    </td>
                    <td>
                        {{ optional($profesor->fecha_nacimiento)->format('d/m/Y') ?? 'No especificada' }}
                    </td>
                    <td>{{ Str::limit($profesor->descripcion, 50) ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No hay profesores registrados</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="total">
        Total de registros: {{ $profesores->count() }}
    </div>
    
    <div class="footer">
        Sistema de Gestión de Profesores | Página 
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