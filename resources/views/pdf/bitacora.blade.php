<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bitácora</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #1e40af;
            font-size: 20px;
            margin: 0;
        }
        .filtros {
            background: #f3f4f6;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #3b82f6;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-size: 11px;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #e5e7eb;
        }
        .fecha {
            color: #6b7280;
            font-size: 10px;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            color: #6b7280;
            font-size: 10px;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
        .resumen {
            margin-top: 20px;
            padding: 10px;
            background: #f9fafb;
            border-left: 4px solid #3b82f6;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 BITÁCORA DE ACTIVIDADES</h1>
        <p style="margin: 5px 0 0; color: #6b7280;">Reporte de altas, bajas y modificaciones</p>
    </div>
    
    <div class="filtros">
        <strong>📅 Período:</strong> 
        {{ $fecha_inicio ?? 'Inicio' }} - {{ $fecha_fin ?? 'Fin' }}<br>
        <strong>🕐 Generado:</strong> {{ $fecha_generacion }}
    </div>
    
    @if($bitacoras->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>USUARIO</th>
                    <th>ACCIÓN REALIZADA</th>
                    <th>FECHA Y HORA</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bitacoras as $registro)
                <tr>
                    <td style="font-weight: bold;">{{ $registro->usuario_nombre }}</td>
                    <td>{{ $registro->accion }}</td>
                    <td class="fecha">{{ $registro->created_at->format('d/m/Y H:i:s') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="resumen">
            <strong>📊 TOTAL:</strong> {{ $bitacoras->count() }} registro(s)
        </div>
    @else
        <div style="text-align: center; padding: 40px; background: #f9fafb;">
            <p style="color: #6b7280;">❌ No hay registros en el período seleccionado</p>
        </div>
    @endif
    
    <div class="footer">
        Sistema de Gestión - Reporte generado automáticamente
    </div>
</body>
</html>