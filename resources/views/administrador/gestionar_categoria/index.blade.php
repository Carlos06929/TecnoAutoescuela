@extends('administrador.admin')

@section('content')
    <!-- ****************************************************-->
    @yield('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-inline">
                        <h1>
                            <center><b>CATEGORIAS</b></center>
                        </h1>
                        <a href="{{ url('administrador/categoria/create') }}" class="btn btn-primary float-end">Nueva
                            Categoria</a>
                </div>
                <div class="pagination justify-content-end">
                    {!! $categorias->links() !!}
                </div>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categorias as $categoria)
                            <tr>
                                <td>{{ $categoria->id }}</td>
                                <td>{{ $categoria->nombre }}</td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="{{ url('administrador/categoria/' . $categoria->id . '/edit') }}"
                                            class="btn btn-info"><i class="fas fa-pencil-alt"></i></a>
                                        <button type="submit" class="btn btn-danger" form="delete_{{ $categoria->id }}"
                                            onclick="return confirm('¿Estás seguro de eliminar el registro?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <form action="{{ route('categoria.destroy', $categoria->id) }}"
                                            id="delete_{{ $categoria->id }}" method="POST" enctype="multipart/form-data"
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
                    {!! $categorias->links() !!}
                </div>
                <div class="fixed bottom-4 right-4 z-50">
                    <div class="fixed bottom-4 right-4 z-50">
                        <div class="p-4 text-lg font-bold text-black rounded-lg bg-blue-500 dark:bg-gray-800 dark:text-gray-300" role="alert">
                            <span class="font-medium">Total de visitas para esta página: </span>{{ $pageVisitsCount }}
                        </div>
                    </div>  
                </div>
            </div>
        </div>
    </div>
@endsection
