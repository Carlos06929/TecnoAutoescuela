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
                    <center><b>Reportes de Nota Ventas</b></center>
                </h1>
                <select name="cliente" id="cliente">
                    <option value="">Selecciones cliente</option>
                    @foreach ($clientes as $cliente)
                        <option value="{{$cliente->id}}">{{$cliente->name}}</option>
                    @endforeach
                </select>
                <input type="date" name="fecha_inicial" id="fecha_inicial">
                <input type="date" name="fecha_fin" id="fecha_fin">
                <button type="button" id="boton_filtro" class="btn btn-primary ml-auto">Filtrar</button>
                <div class="row">
                    @can('reporte_ventas.send')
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
                    {!! $nota_ventas->links() !!}
                </div>
                <table id="lista_nota_ventas" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NIT</th>
                            <th>Fecha Hora</th>
                            <th>Monto Total</th>
                            <th>Nombre del Cliente</th>
                            <th>Usuario</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($nota_ventas as $nota_venta)
                            <tr>
                                <td>{{ $nota_venta->id }}</td>
                                <td>{{ $nota_venta->nit }}</td>
                                <td>{{ $nota_venta->fecha_hora }}</td>
                                <td>{{ $nota_venta->monto_total }}</td>
                                <td>{{ $nota_venta->nombre_cliente }}</td>
                                <td>{{ $nota_venta->users->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination justify-content-end">
                    {!! $nota_ventas->links() !!}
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

                    let cliente = $('#cliente').val();
                    let fechaInicial = $('#fecha_inicial').val();
                    let fechaFin = $('#fecha_fin').val();

                    $.ajax({
                        url: "{{ route('ventas.filtrar') }}",
                        method: 'POST',
                        data: {
                            cliente: cliente,
                            fecha_inicial: fechaFin,
                            fecha_fin : fechaFin,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            let tbody = '';
                            response.nota_ventas.data.forEach(function (venta) {
                                tbody += `
                            <tr>
                                <td>${venta.id}</td>
                                <td>${venta.nit}</td>
                                <td>${venta.fecha_hora}</td>
                                <td>${venta.monto_total}</td>
                                <td>${venta.nombre_cliente}</td>
                                <td>${venta.users.name}</td>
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
                        url: "{{ route('reporte.ventas_send') }}",
                        method: 'POST',
                        data: {
                            email_send: email,
                            cliente_id: $('#cliente').val(),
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
