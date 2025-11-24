@extends('administrador.admin')

@section('content')
<!-- ****************************************************-->
@yield('content')
<div class="row">
    <div class="col-md-12">
        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif
        <div class="card">
            <div class="card-header d-inline">
                <h1>
                    <center><b>Reportes de Compras</b></center>
                </h1>
                <select name="proveedor" id="proveedor">
                    <option value="">Seleccione Proveedor</option>
                    @foreach ($proveedores as $proveedor)
                        <option value="{{$proveedor->id}}">{{$proveedor->nombre}}</option>
                    @endforeach
                </select>
                <select name="usuario" id="usuario">
                    <option value="">Seleccione Usuario</option>
                    @foreach ($usuarios as $usuario)
                        <option value="{{$usuario->id}}">{{$usuario->name}}</option>
                    @endforeach
                </select>
                <input type="date" name="fecha_inicial" id="fecha_inicial">
                <input type="date" name="fecha_fin" id="fecha_fin">
                <button type="button" id="boton_filtro" class="btn btn-primary ml-auto">Filtrar</button>
                <div class="row">
                    @can('reporte_compras.send')
                        <div class="row">
                            <div class="col-2">
                            <button type="button" id="boton_send" class="btn btn-primary ml-auto">Enviar</button>
                            </div>
                            <div class="col-2">
                                <input type="email" name="email_send" id="email_send">
                            </div>
                        </div>
                    @endcan
                </div>
                <div class="pagination justify-content-end">
                    {!! $compras->links() !!}
                </div>
                <table id="lista_nota_ventas" class="table table-bordered table-striped">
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
                        @foreach ($compras as $compra)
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
                <div class="pagination justify-content-end">
                    {!! $compras->links() !!}
                </div>
                <div class="fixed bottom-4 right-4 z-50">
                    <div class="p-4 text-lg font-bold text-black rounded-lg bg-blue-500 dark:bg-gray-800 dark:text-gray-300"
                        role="alert">
                        <span class="font-medium">Total de visitas para esta página: </span>{{ $pageVisitsCount }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script>
            $(document).ready(function () {
                $('#boton_filtro').click(function (e) {
                    e.preventDefault();

                    let usuario = $('#usuario').val();
                    let proveedor = $('#proveedor').val();
                    let fechaInicial = $('#fecha_inicial').val();
                    let fechaFin = $('#fecha_fin').val();

                    $.ajax({
                        url: "{{ route('compras.filtrar') }}",
                        method: 'POST',
                        data: {
                            usuario: usuario,
                            proveedor: proveedor,
                            fecha_inicial: fechaFin,
                            fecha_fin : fechaFin,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            let tbody = '';
                            response.compras.data.forEach(function (compra) {
                                tbody += `
                            <tr>
                                <td>${compra.id}</td>
                                <td>${compra.proveedor_nombre}</td>
                                <td>${compra.fechaHora}</td>
                                <td>${compra.total}</td>
                                <td>${compra.estado==0?'Pendiente':(compra.estado==1?'Enviado':'Recibido')}</td>
                                <td>${compra.usuario_nombre}</td>
                            </tr>
                        `;
                            });

                            $('#lista_nota_ventas tbody').html(tbody);

                            // Actualizar paginación
                            $('.pagination').html(response.links);
                        },
                        error: function (xhr) {
                            console.error('Error:', xhr);
                        }
                    });
                });
                
                $('#boton_send').click(function(e) {
                    e.preventDefault();
                    
                    let email = $('#email_send').val();
                    if (!email) {
                        alert('El correo es obligatorio');
                        return;
                    }
                    
                    $.ajax({
                        url: "{{ route('reporte.compras_send') }}",
                        method: 'POST',
                        data: {
                            email_send: email,
                            proveedor: $('#proveedor').val(),
                            usuario: $('#usuario').val(),
                            fecha_inicial: $('#fecha_inicial').val(),
                            fecha_fin: $('#fecha_fin').val(),
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            alert(response.message);
                        },
                        error: function(xhr) {
                            alert(xhr.responseJSON.errors.email_send[0]);
                        }
                    });
                });
            });
        </script>
    @endpush
    @endsection
