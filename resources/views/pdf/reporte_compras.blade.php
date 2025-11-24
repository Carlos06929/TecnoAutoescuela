<!DOCTYPE html>
<html>
<head>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 5px; }
    </style>
</head>
<body>
    <h2>Reporte de Compras</h2>
    <p>Empleado: {{ $empleado ? $empleado->name : 'Todos' }}</p>
    <p>Proveedor: {{ $proveedor ? $proveedor->nombre : 'Todos' }}</p>
    <p>Periodo: {{ $fecha_inicial }} - {{ $fecha_fin }}</p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Prooveedor</th>
                <th>Fecha Hora</th>
                <th>Monto Total</th>
                <th>Estado</th>
                <th>Usuario</th>
            </tr>
        </thead>
        <tbody>
            @foreach($compras as $compra)
                <tr>
                    <td>{{ $compra->id }}</td>
                    <td>{{ $compra->proveedor_nombre }}</td>
                    <td>{{ $compra->fechaHora }}</td>
                    <td>{{ $compra->total }}</td>
                    <td>{{ $compra->estado==0?'Pendiente':($compra->estado==1?'Enviado':'Recibido') }}</td>
                    <td>{{ $compra->usuario_nombre }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>