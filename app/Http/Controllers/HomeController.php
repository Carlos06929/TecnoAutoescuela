<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Categoria;
use App\Models\DetalleCarrito;
use App\Models\NotaVenta;
use App\Models\PageVisit;
use App\Models\Producto;
use App\Models\Promocion;
use App\Models\Subcategoria;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    /*public function __construct()
    {
        $this->middleware('auth');
    }*/

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        //$productos = Producto::get();
        $productos = DB::table('producto_almacens')
            ->join('producto', 'producto_almacens.producto_id', '=', 'producto.id')
            ->join('subcategoria', 'producto.subcategoria_id', '=', 'subcategoria.id')
            ->select('producto_almacens.*', 'producto.*', 'subcategoria.nombre AS nombre_subcategoria')
            ->where('producto_almacens.stock', '>', 0)
            ->get();
        
        $subcategorias = Subcategoria::get();
        $promociones = Promocion::get();
        if (auth()->user()) {
            if (auth()->user()->tipo == 'Empleado' || auth()->user()->tipo == 'Proveedor') {
                //Visitas
                $page = 'Home-Empleado'; // Reemplaza con el nombre único de tu página
                $pageVisits = PageVisit::firstOrCreate(['page' => $page]);
                $pageVisitsCount = $pageVisits->visits;

                // Incrementa el contador
                $pageVisits->increment('visits');
                //
                $usuarios = User::get();
                $notaVentas = NotaVenta::get();
                
                $productos = DB::select('select * from productos_vendidos');
                $productos_cantidad = DB::select('select * from productos_vendidos_cantidad');
                $dias = DB::select('select * from ventasxall');
                $mes = DB::select('select * from ventasxmes');
                $anual = DB::select('select * from ventasxanio');
                
                //-----------------------------
                //$productos = [(object)['producto_nombre'=>'12-23', 'monto'=>32],(object)['producto_nombre'=>'1a2-23', 'monto'=>123],(object)['producto_nombre'=>'12-2da3', 'monto'=>1]];
                //$productos_cantidad = [(object)['producto_nombre'=>'12-23', 'cantidad'=>32],(object)['producto_nombre'=>'1a2-23', 'cantidad'=>123],(object)['producto_nombre'=>'12-2da3', 'cantidad'=>1]];
                //$dias = [(object)['fecha'=>'12-23', 'monto'=>2],(object)['fecha'=>'123-4', 'monto'=>12],(object)['fecha'=>3, 'monto'=>11],(object)['fecha'=>4, 'monto'=>2]];
                //$mes = [];
                //$anual = [];
                //------------------
                $total = 0;
                foreach ($notaVentas as $notaVenta) {
                    $total += $notaVenta->monto_total;
                }
                return view('administrador.home', compact('usuarios', 'pageVisitsCount', 'notaVentas', 'total', 'productos', 'productos_cantidad', 'dias', 'mes', 'anual'));
            }
            if (auth()->user()->tipo == 'Cliente') {
                //Visitas
                $page = 'Home-Cliente'; // Reemplaza con el nombre único de tu página
                $pageVisits = PageVisit::firstOrCreate(['page' => $page]);
                $pageVisitsCount = $pageVisits->visits;

                // Incrementa el contador
                $pageVisits->increment('visits');
                //
                $carrito = Carrito::where('cliente_id', auth()->user()->id);
                $carrito = $carrito->where('estado', 0)->first();
                $detallesCarrito = DetalleCarrito::get();
                return view('cliente.home', compact('productos', 'carrito', 'pageVisitsCount', 'detallesCarrito', 'subcategorias', 'promociones'));
            }
        }
        //Visitas
        $page = 'Invitado'; // Reemplaza con el nombre único de tu página
        $pageVisits = PageVisit::firstOrCreate(['page' => $page]);
        $pageVisitsCount = $pageVisits->visits;

        // Incrementa el contador
        $pageVisits->increment('visits');
        //
        return view('cliente.home', compact('productos', 'subcategorias', 'pageVisitsCount', 'promociones'));
    }

    public function indexA()
    {
        return view('administrador.home');
    }
    public function indexC()
    {
        return view('cliente.home');
    }
}
