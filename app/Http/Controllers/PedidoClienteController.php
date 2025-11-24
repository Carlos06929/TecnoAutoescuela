<?php

namespace App\Http\Controllers;

use App\Models\AddressClient;
use App\Models\Carrito;
use App\Models\DetalleCarrito;
use App\Models\factura;
use App\Models\PageVisit;
use App\Models\Pago;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Subcategoria;
use App\Models\TipoPago;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PedidoClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //Visitas
        $page = 'PedidosClientes-Index'; // Reemplaza con el nombre único de tu página
        $pageVisits = PageVisit::firstOrCreate(['page' => $page]);
        $pageVisitsCount = $pageVisits->visits;

        // Incrementa el contador
        $pageVisits->increment('visits');
        //
        $detallesCarrito = DetalleCarrito::get();
        $productos = Producto::get();
        $carritos = Carrito::where('cliente_id', auth()->user()->id)->paginate(10);
        $pedidos = Pedido::get();
        $subcategorias = Subcategoria::get();
        return (view('cliente.pedidos.index', compact('pedidos', 'carritos', 'detallesCarrito', 'productos', 'pageVisitsCount', 'subcategorias')));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $pedido = Pedido::findOrFail($id);
        if ($pedido->id_direcciono) {
            $direccion = AddressClient::findOrFail($pedido->id_direccion);
        } else {
            $direccion = null;
        }
        
        $carritoCliente = Carrito::where('id', $pedido->id_carrito)->first();
        $detallesCarritos = DetalleCarrito::where('carrito_id', $carritoCliente->id)->paginate(10);
        $productos = Producto::get();
        $detallesCarrito = DetalleCarrito::get();
        $subcategorias = Subcategoria::get();
        $carrito = Carrito::where('cliente_id', auth()->user()->id);
        $carrito = $carrito->where('estado', 0)->first();
        return (view('cliente.pedidos.show', compact('pedido', 'carritoCliente', 'detallesCarritos', 'productos', 'detallesCarrito', 'carrito', 'direccion', 'subcategorias')));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        /*
        //Factura
        $factura = factura::where('id_pedido', $id)->first();
        $user = User::findOrfail($factura->id_cliente);
        $pedido = pedido::findOrFail($factura->id_pedido);
        $pago = Pago::findOrfail($pedido->id_pago);
        $tipoPago = TipoPago::findOrFail($pago->id_tipoPago);
        $productos = Producto::get();
        $carrito = Carrito::findOrFail($pedido->id_carrito);
        $detallesCarritos = DetalleCarrito::get()->where('idCarrito', $carrito->id);
        return view('administrador.gestionar_pedidos.factura', compact('factura', 'user', 'tipoPago', 'productos', 'detallesCarritos', 'pago'));
        */
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
