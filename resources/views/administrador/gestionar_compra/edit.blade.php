@extends('administrador.admin')

@section('content')
    <main class="d-flex w-100">
        <div class="container d-flex flex-column">
            <div class="row vh-110">
                <div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
                    <div class="d-table-cell align-middle">
                        <div class="text-center mt-4">
                            <h1 class="h2">Modificar Compra</h1>
                            <p class="lead">
                                Asegurese de ingresar los datos correctos
                            </p>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="m-sm-4">
                                    <!--route de form -->
                                    <form action="{{ route('compra.update', $notaIng->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <!--  {{ csrf_field() }}  -->
                                        <!--  -->
                                        <div class="mb-3">
                                            <label class="form-label">Proveedor</label>
                                            <select name="idproveedor" class="form-control">
                                                @foreach ($proveedores as $proveedor)
                                                    <option value="{{ $proveedor->id }}"
                                                        @if ($proveedor->id == $notaIng->idproveedor) selected @endif>
                                                        {{ $proveedor->nombre }}
                                                    </option>
                                                @endforeach
                                                <option value=""> Seleccione Un Proveedor... </option>
                                            </select>
                                            @error('idproveedor')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Tranajadores</label>
                                            <select name="idempleado" class="form-control">
                                                @foreach ($empleados as $empleado)
                                                    <option value="{{ $empleado->id }}"
                                                        @if ($empleado->id == $notaIng->idempleado) selected @endif>
                                                        {{ $empleado->name }}
                                                    </option>
                                                @endforeach
                                                <option value=""> Seleccione Un Trabajador... </option>
                                            </select>
                                            @error('idempleado')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Estado</label>
                                            <select name="estado" class="form-control">
                                                    <option value="1"
                                                        @if (1 == $notaIng->estado) selected @endif>
                                                        Enviado
                                                    </option>
                                                    <option value="2"
                                                        @if (2 == $notaIng->estado) selected @endif>
                                                        Recibido
                                                    </option>
                                                <option value="0"
                                                    @if (0 == $notaIng->estado) selected @endif> Pendiente </option>
                                            </select>
                                            @error('estado')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="text-center mt-3">
                                            <button type="submit" class="btn btn-lg btn-primary"><i class="fa fa-pencil-alt"></i> Guardar</button>
                                            <a href="{{ url('administrador/compra') }}"
                                                class="btn btn-primary float-end"><i class="fa fa-arrow-left"></i> Volver</a>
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
