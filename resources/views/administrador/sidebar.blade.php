<!-- ********************************SIDEBAR-PANEL************************************************************** -->
<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="{{ url('/home') }}">
            <span class="align-middle"><img
                    src="{{ url('https://bucket-tecno-celulares.s3.us-east-1.amazonaws.com/utils/Logo.jpg') }}"
                    width=200px></span>
        </a>
        <!-- *******************************USUARIOS*********************************************** -->
        <ul class="sidebar-nav">
            @canany(['empleado.index', 'cliente.index', 'role.index', 'bitacora.index'])
                <li class="sidebar-header">
                    USUARIOS
                </li>
                @can('empleado.index')
                    <li class="sidebar-item ">
                        <a class="sidebar-link" href="{{ url('administrador/empleados') }}">
                            <i class="fa fa-user-tie"></i> <span class="align-middle">Gestionar Empleados</span>
                        </a>
                    </li>
                @endcan
                @can('cliente.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/clientes') }}">
                            <i class="fa fa-user"></i> <span class="align-middle">Gestionar Clientes</span>
                        </a>
                    </li>
                @endcan
                @can('role.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/roles') }}">
                            <i class="fa fa-user-lock"></i> <span class="align-middle">Roles</span>
                        </a>
                    </li>
                @endcan
                @can('bitacora.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/bitacoras') }}">
                            <i class="fa fa-clipboard"></i> <span class="align-middle">Bitácora</span>
                        </a>
                    </li>
                @endcan
            @endcanany
            <!-- *******************************Productos*********************************************** -->
            @canany(['producto.index', 'categoria.index', 'subcategoria.index', 'promociones.index'])
                <li class="sidebar-header">
                    INSUMOS
                </li>
                @can('producto.index')
                    <li class="sidebar-item ">
                        <a class="sidebar-link" href="{{ route('producto.admin.index') }}">
                            <i class="align-middle" data-feather="grid"></i> <span class="align-middle">Productos</span>
                        </a>
                    </li>
                @endcan
                @can('categoria.index')
                    <li class="sidebar-item ">
                        <a class="sidebar-link" href="{{ route('categoria.admin.index') }}">
                            <i class="align-middle" data-feather="grid"></i> <span class="align-middle">Categorias</span>
                        </a>
                    </li>
                @endcan
                @can('subcategoria.index')
                    <li class="sidebar-item ">
                        <a class="sidebar-link" href="{{ route('subcategoria.admin.index') }}">
                            <i class="align-middle" data-feather="grid"></i> <span class="align-middle">Subcategorias</span>
                        </a>
                    </li>
                @endcan
                @can('promociones.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/promociones') }}">
                            <i class="align-middle" data-feather="tag"></i> <span class="align-middle">Promociones</span>
                        </a>
                    </li>
                @endcan
            @endcanany
            <!-- *******************************Productos*********************************************** -->
            @canany(['proveedor.index', 'almacen.index', 'compra.index', 'notaIngreso.index', 'notaBaja.index'])
                <li class="sidebar-header">
                    INVENTARIO
                </li>
                @can('proveedor.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/proveedor') }}">
                            <i class="align-middle" data-feather="users"></i> <span class="align-middle">Proveedores</span>
                        </a>
                    </li>
                @endcan
                @can('almacen.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/almacen') }}">
                            <i class="align-middle" data-feather="users"></i> <span class="align-middle">Almacenes</span>
                        </a>
                    </li>
                @endcan
                @can('compra.index')
                    <li class="sidebar-item ">
                        <a class="sidebar-link" href="{{ url('administrador/compra') }}">
                            <i class="fa fa-clipboard"></i> <span class="align-middle">Compras</span>
                        </a>
                    </li>
                @endcan
                @can('notaIngreso.index')
                    <li class="sidebar-item ">
                        <a class="sidebar-link" href="{{ url('administrador/notaIngreso') }}">
                            <i class="fa fa-clipboard"></i> <span class="align-middle">Ingresos</span>
                        </a>
                    </li>
                @endcan
                @can('notaBaja.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/notaBaja') }}">
                            <i class="fa fa-clipboard"></i> <span class="align-middle">Bajas</span>
                        </a>
                    </li>
                @endcan
            @endcanany
            <!-- ***********************************ASISTENCIAS****************************************************************************** -->
            @canany(['notaVentas.index', 'pedidos.index', 'carrito.index', 'notaBaja.index'])
                <li class="sidebar-header">
                    VENTAS
                </li>
                @can('notaVentas.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/notaVentas') }}">
                            <i class="align-middle" data-feather="shopping-bag"></i> <span class="align-middle">Nota
                                Ventas</span>
                        </a>
                    </li>
                @endcan
                @can('pedidos.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/pedidos') }}">
                            <i class="align-middle" data-feather="shopping-bag"></i> <span class="align-middle">Pedidos</span>
                        </a>
                    </li>
                @endcan
                @can('carrito.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/carritosClientes') }}">
                            <i class="align-middle" data-feather="shopping-cart"></i> <span
                                class="align-middle">Carritos</span>
                        </a>
                    </li>
                @endcan
                @can('notaBaja.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/pagosAdmin') }}">
                            <i class="align-middle" data-feather="dollar-sign"></i> <span class="align-middle">
                                Pagos</span>
                        </a>
                    </li>
                @endcan
            @endcanany
            @canany(['reporte_ventas.index', 'reportes_compras.index'])
                <li class="sidebar-header">
                    REPORTES
                </li>
                @can('reporte_ventas.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/reporte_ventas') }}">
                            <i class="align-middle" data-feather="shopping-bag"></i> <span class="align-middle">Reporte de Ventas</span>
                        </a>
                    </li>
                @endcan
                @can('reporte_compras.index')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ url('administrador/reporte_compras') }}">
                            <i class="align-middle" data-feather="shopping-bag"></i> <span class="align-middle">Reporte de Compras</span>
                        </a>
                    </li>
                @endcan

            @endcanany
        </ul>
    </div>
</nav>
