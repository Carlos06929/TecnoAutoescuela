<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { padding: 20px; background: #f5f5f5; }
        .content { padding: 20px; }
        .footer { padding: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Reporte de Ventas</h2>
    </div>
    
    <div class="content">
        <p>Adjunto encontrará el reporte de ventas en formato PDF.</p>
        <p>Filtros aplicados:</p>
        <ul>
            <li>Fecha inicial: {{ $fecha_inicial ?? 'No especificada' }}</li>
            <li>Fecha final: {{ $fecha_fin ?? 'No especificada' }}</li>
            <li>Cliente: {{ $cliente ? $cliente->name : 'Todos' }}</li>
        </ul>
    </div>

    <div class="footer">
        <p>Sistema de Ventas</p>
    </div>
</body>
</html>