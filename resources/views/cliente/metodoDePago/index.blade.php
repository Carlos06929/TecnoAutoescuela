@extends('cliente.cliente')
@section('content')
    <!-- Order Details -->
    <div class="section">
        <!-- container -->
        <div class="container">
            <!-- row -->
            <div class="row">
                <div class="col-md-12 order-details">
                    <div class="section-title text-center">
                        <h3 class="title">Tu Orden</h3>
                    </div>
                    <div class="order-summary">
                        <div class="order-col">
                            <div><strong>PRODUCTO</strong></div>
                            <div><strong>TOTAL</strong></div>
                        </div>
                        <div class="order-products">
                            <?php $total = 0; ?>
                            @foreach ($detallesCarrito as $detalleCarrito)
                                @if ($detalleCarrito->carrito_id == $carrito->id)
                                    @foreach ($productos as $producto)
                                        @if ($detalleCarrito->producto_almacen_id == $producto->id)
                                            <?php $total += $detalleCarrito->cantidad * $detalleCarrito->precio; ?>
                                            <div class="order-col">
                                                <div>{{ $detalleCarrito->cantidad }}x {{ $producto->nombre }}</div>
                                                <div>{{ $detalleCarrito->precio * $detalleCarrito->cantidad }} Bs</div>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
                            @endforeach
                        </div>
                        <div class="order-col">
                            <div><strong>TOTAL</strong></div>
                            <div><strong class="order-total">{{ $total }} Bs</strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- /Order Details -->
    <div class="d-table-cell align-middle">
        <div class="text-center mt-4">
            <h3 class="title">MÉTODO DE PAGO</h3>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="m-sm-4">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <td>QR Pago Facil</td>
                                    <!--
                                        <td>
                                            <div class="btn-group" role="group" aria-label="Basic example">
                                                <a href="{{ route('pagos.show', 0) }}" id="pago-btn"
                                                    class="primary-btn order-submit"><i class="fa fa-check"></i></a>
                                            </div>
                                        </td>
                                    -->
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-table-cell align-middle">
        <div class="text-center mt-4">
            <h3 class="title">ELEGIR UNA DIRECCIÓN</h3>
            <h5 class="title">(En caso de recoger en el local omitir este campo)</h5>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="m-sm-4">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <tbody>
                                @foreach ($direcciones as $direccion)
                                    <tr>
                                        <td>
                                            {{ $direccion->nombre }}
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group" aria-label="Basic example">
                                                <a href="{{ route('pagos.show', $direccion->id) }}"
                                                    class="primary-btn order-submit"><i class="fa fa-check"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td>
                                        Sin envio (Retiro en el local)
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group" aria-label="Basic example">
                                            <a href="{{ route('pagos.show', 0) }}"
                                                class="primary-btn order-submit"><i class="fa fa-check"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="fixed bottom-4 right-4 z-50">
        <div class="fixed bottom-4 right-4 z-50">
            <div class="p-4 text-lg font-bold text-black rounded-lg bg-blue-500 dark:bg-gray-800 dark:text-gray-300"
                role="alert">
                <span class="font-medium">Total de visitas para esta página: </span>{{ $pageVisitsCount }}
            </div>
        </div>
    </div>
@endsection
