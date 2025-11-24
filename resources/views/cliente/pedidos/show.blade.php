@extends('cliente.cliente')
@section('content')
    <div class="card mt-3">
        <div class="card-header d-inline">
            <h1>
                <center><b>Detalles - Pedido</b></center>
            </h1>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-2">
                    <a href="{{ route('pedidosCliente.index') }}" class="primary-btn order-submit">
                        <i class="fa fa-arrow-left"></i>
                        Volver</a>
                </div>
                <div class="pagination justify-content-end">
                    {{ $detallesCarritos->links() }}
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Cantidad</th>
                            <th>Precio (Bs)</th>
                            <th>Total (Bs)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $valor = 1;
                        $total = 0;
                        ?>
                        @foreach ($detallesCarritos as $detalleCarrito)
                            @foreach ($productos as $producto)
                                @if ($detalleCarrito->producto_almacen_id == $producto->id)
                                    <tr>
                                        <th scope="row">{{ $valor++ }}</th>
                                        <td>{{ $producto->nombre }}</td>
                                        <td>{{ $detalleCarrito->cantidad }}</td>
                                        <td>{{ $detalleCarrito->precio }}</td>
                                        <?php
                                        $total = $total + $detalleCarrito->precio;
                                        ?>
                                        <td>{{ $detalleCarrito->cantidad * $detalleCarrito->precio }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach
                        <!--
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <th>Costo De Envío</th>
                                    <td>150</td>
                                </tr>-->
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <th>Monto Total</th>
                            <td>{{ $total }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @if ($direccion)
            <div class="card-header d-inline">
                <h1>
                    <center><b>Dirección</b></center>
                </h1>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Dirección 1</th>
                                    <th>Ciudad</th>
                                    <th>Departamento</th>
                                    <th>Bolivia</th>
                                    <th>Código Postal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $valor = 1;
                                ?>
                                <tr>
                                    <th scope="row">{{ $valor++ }}</th>
                                    <td>{{ $direccion->nombre }}</td>
                                    <td>{{ $direccion->ciudad }}</td>
                                    <td>{{ $direccion->departament }}</td>
                                    <td>{{ $direccion->pais }}</td>
                                    <td>{{ $direccion->codigo_postal }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
        <div class="pagination justify-content-end">
            {{ $detallesCarritos->links() }}
        </div>
    </div>
@endsection
