@extends('administrador.admin')

@section('content')
    <!-- ****************************************************-->
    @yield('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-inline">
                    <h1>
                        <center><b>ALMACENES</b></center>
                    </h1>
                    <a href="{{ url('administrador/almacen/create') }}" class="btn btn-primary float-end">Nuevo
                        Almacen</a>
                </div>
                <div class="pagination justify-content-end">
                    {!! $almacens->links() !!}
                </div>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Direccion</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($almacens as $almacen)
                            <tr>
                                <td>{{ $almacen->id }}</td>
                                <td>{{ $almacen->nombre }}</td>
                                <td>{{ $almacen->direccion }}</td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="{{ url('administrador/almacen/' . $almacen->id . '/edit') }}"
                                            class="btn btn-info"><i class="fas fa-pencil-alt"></i></a>
                                        <a href="{{ route('almacen.show', $almacen->id) }}" class="btn btn-dark"><i
                                                class="fas fa-eye"></i></a>
                                        <button type="submit" class="btn btn-danger" form="delete_{{ $almacen->id }}"
                                            onclick="return confirm('¿Estás seguro de eliminar el registro?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <form action="{{ route('almacen.destroy', $almacen->id) }}"
                                            id="delete_{{ $almacen->id }}" method="POST" enctype="multipart/form-data"
                                            hidden>
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination justify-content-end">
                    {!! $almacens->links() !!}
                </div>
                <div class="fixed bottom-4 right-4 z-50">
                    <div class="fixed bottom-4 right-4 z-50">
                        <div class="p-4 text-lg font-bold text-black rounded-lg bg-blue-500 dark:bg-gray-800 dark:text-gray-300"
                            role="alert">
                            <span class="font-medium">Total de visitas para esta página: </span>{{ $pageVisitsCount }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
