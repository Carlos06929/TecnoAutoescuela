<!DOCTYPE html>
<html>
<head>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 5px; }
    </style>
</head>
<body>
    <h2>Reporte de Ventas</h2>
    <p>Cliente: {{ $cliente ? $cliente->name : 'Todos' }}</p>
    <p>Periodo: {{ $fecha_inicial }} - {{ $fecha_fin }}</p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NIT</th>
                <th>Fecha</th>
                <th>Monto</th>
                <th>Cliente</th>
                <th>Usuario</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ventas as $venta)
                <tr>
                    <td>{{ $venta->id }}</td>
                    <td>{{ $venta->nit }}</td>
                    <td>{{ $venta->fecha_hora }}</td>
                    <td>{{ $venta->monto_total }}</td>
                    <td>{{ $venta->nombre_cliente }}</td>
                    <td>{{ $venta->users->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>