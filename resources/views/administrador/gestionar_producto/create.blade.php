@extends('administrador.admin')

@section('content')
    <main class="d-flex w-100">
        <div class="container d-flex flex-column">
            <div class="row vh-110">
                <div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
                    <div class="text-center mt-3">
                    </div>
                    <div class="d-table-cell align-middle">
                        <div class="text-center mt-4">
                            <h1 class="h2">Agregar Nuevo Producto</h1>
                            <p class="lead">
                                Asegurese de ingresar los datos correctos
                            </p>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="m-sm-4">
                                    <!--route de form -->
                                    <form action="{{ route('producto.store') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <!--  {{ csrf_field() }}  -->
                                        <!--  -->
                                        <div class="mb-3">
                                            <label class="form-label">Nombre</label>
                                            <input class="form-control form-control-lg" type="text" name="nombre"
                                                placeholder="Ingrese el nombre del producto" />
                                            @error('nombre')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Descripcion</label>
                                            <input class="form-control form-control-lg" type="text" name="descripcion"
                                                placeholder="Ingrese una descripcion" />
                                            @error('descripcion')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <!--
                                        <div class="mb-3">
                                            <label class="form-label">Stock</label>
                                            <input class="form-control form-control-lg" type="numeric" name="stock"
                                                placeholder="Stock" />
                                            @error('stock')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    -->
                                        <div class="mb-3">
                                            <label class="form-label">Precio De Venta</label>
                                            <input class="form-control form-control-lg" type="decimal" name="precio"
                                                placeholder="00.00" />
                                            @error('precio')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Subcategoria</label>
                                            <select name="subcategoria_id" class="form-control">
                                                @foreach ($subcategorias as $subcategoria)
                                                    <option value="{{ $subcategoria->id }}">
                                                        {{ $subcategoria->nombre }}
                                                    </option>
                                                @endforeach
                                                <option selected value=""> Seleccione Una subcategoria... </option>
                                            </select>
                                            @error('subcategoria_id')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Imagen</label>
                                            <input class="form-control" type="file" name="imagen" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Promocion - Descuento</label>
                                            <select name="promocion_id" class="form-control">
                                                @foreach ($promociones as $promocion)
                                                    <option value="{{ $promocion->id }}">
                                                        - {{ $promocion->descuento }} %
                                                    </option>
                                                @endforeach
                                                <option selected value=""> Seleccione Una Promoción... </option>
                                            </select>
                                            @error('promocion_id')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="text-center mt-3">
                                            <button type="submit" class="btn btn-lg btn-primary">Guardar</button>
                                            <a href="{{ url('administrador/producto') }}"
                                                class="btn btn-primary float-end">Volver</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
