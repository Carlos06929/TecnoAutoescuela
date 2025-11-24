@extends('administrador.admin')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <main class="d-flex w-100">
                <div class="container d-flex flex-column">
                    <div class="row vh-110">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-2">
                                        <a href="{{ route('productoAlmacen.show', $almacen->id) }}"
                                            class="btn btn-primary ml-auto">
                                            <i class="fas fa-plus"></i>
                                            Producto</a>
                                    </div>
                                    <div class="pagination justify-content-end">
                                        {{ $productosAlmacen->links() }}
                                    </div>
                                </div>
                                <table class="table table-bordered border-primary align-middle">
                                    <div class="m-sm-4">
                                        <h1 class="h2">Detalle Del Almacen Nro {{ $almacen->id }}</h1>
                                        <thead>
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th scope="col">ID Almacen</th>
                                                <th scope="col">Producto</th>
                                                <th scope="col">Stock</th>
                                                <th scope="col">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table-group-divider">
                                            @foreach ($productosAlmacen as $productoAlmacen)
                                                <tr>
                                                    <td>{{ $productoAlmacen->id }}</td>
                                                    <td>{{ $productoAlmacen->almacen_id }}</td>
                                                    @foreach ($productos as $producto)
                                                        @if ($producto->id == $productoAlmacen->producto_id)
                                                            <td>{{ $producto->nombre }}</td>
                                                        @endif
                                                    @endforeach
                                                    <td>{{ $productoAlmacen->stock }}</td>
                                                    <td>
                                                        <div class="btn-group" role="group" aria-label="Basic example">
                                                            <!--
                                                            <a href="{{ url('administrador/productoAlmacen/' . $productoAlmacen->id . '/edit') }}"
                                                                class="btn btn-info"><i class="fas fa-pencil-alt"></i></a>
                                                            -->
                                                            <button type="submit" class="btn btn-danger"
                                                                form="delete_{{ $productoAlmacen->id }}"
                                                                onclick="return confirm('¿Estás seguro de eliminar el registro?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                            <form action="{{ route('productoAlmacen.destroy', $productoAlmacen->id) }}"
                                                                id="delete_{{ $productoAlmacen->id }}" method="POST"
                                                                enctype="multipart/form-data" hidden>
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </div>
                                </table>
                                <div class="row">
                                    <div class="pagination justify-content-end">
                                        {{ $productosAlmacen->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection
