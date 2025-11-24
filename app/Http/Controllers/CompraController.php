<?php

namespace App\Http\Controllers;

use App\Models\Almacen;
use App\Models\notaingreso;
use App\Models\ProductoAlmacen;
use Illuminate\Http\Request;
use App\Http\Controllers\ProductoController;
use App\Http\Requests\ProductoFormRequest;
use App\Http\Requests\StoreCompraRequest;
use App\Http\Requests\UpdateCompraRequest;
use App\Models\Bitacora;
use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\detallenotaingreso;
use App\Models\PageVisit;
use Illuminate\Support\Facades\DB;
use App\Models\Persona;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;

date_default_timezone_set('America/La_Paz');

class CompraController extends Controller
{
    function __construct()
    {
        $this->middleware('can:compra.index', ['only' => 'index']);
        $this->middleware('can:compra.show', ['only' => 'show']);
        $this->middleware('can:compra.create', ['only' => ['create', 'store']]);
        $this->middleware('can:compra.update', ['only' => ['edit', 'update']]);
        $this->middleware('can:compra.delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //Visitas
        $page = 'Compras-Index'; // Reemplaza con el nombre único de tu página
        $pageVisits = PageVisit::firstOrCreate(['page' => $page]);
        $pageVisitsCount = $pageVisits->visits;
        // Incrementa el contador
        $pageVisits->increment('visits');
        //
        if (auth()->user()->tipo == 'Proveedor') {
            $proveedor = Proveedor::where('correo', auth()->user()->email)->first();
            $notasIng = Compra::where('idproveedor', $proveedor->id)->paginate(10);
        } else {
            $notasIng = Compra::paginate(10);
        }
        $proveedores = Proveedor::get();
        $empleados = User::where('tipo', 'Empleado')->get();
        return view('administrador.gestionar_compra.index', compact('notasIng', 'proveedores', 'empleados', 'pageVisitsCount'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $proveedores = Proveedor::get();
        return view('administrador.gestionar_compra.create', compact('proveedores'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCompraRequest $request)
    {
        Compra::create($request->validated());
        //Bitacora
        $id2 = Auth::id();
        $user = User::where('id', $id2)->first();
        $action = "Creó una nueva Compra";
        $bitacora = Bitacora::create();
        $bitacora->tipou = $user->tipo;
        $bitacora->name = $user->name;
        $bitacora->actividad = $action;
        $bitacora->fechaHora = date('Y-m-d H:i:s');
        $bitacora->ip = $request->ip();
        $bitacora->save();
        //----------
        return redirect()->route('compra.index')->with('mensaje', 'Nota Creada Con Éxito.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\notaingreso  $notaingreso
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
        $notaIng = Compra::findOrFail($id);
        $productos = Producto::get();
        $almacenes = Almacen::get();
        $detallesNotaIng = DetalleCompra::where('idcompra', $id)->paginate(10);
        return view('administrador.gestionar_detalle_compra.index', compact('productos', 'detallesNotaIng', 'notaIng', 'almacenes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\notaingreso  $notaingreso
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $notaIng = Compra::findOrFail($id);
        $proveedores = Proveedor::get();
        $empleados = User::where('tipo', 'Empleado')->get();
        return view('administrador.gestionar_compra.edit', compact('notaIng', 'proveedores', 'empleados'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\notaingreso  $notaingreso
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCompraRequest $request, $id)
    {
        $notaIng = Compra::findOrFail($id);
        if ($request->estado === '2' && $notaIng->estado !== $request->estado) {
            $this->create_nota_ingreso($notaIng);
        }
        $notaIng->update($request->validated());
        //Bitacora
        $id2 = Auth::id();
        $user = User::where('id', $id2)->first();
        $action = "Actualizó un registro de una Compra";
        $bitacora = Bitacora::create();
        $bitacora->tipou = $user->tipo;
        $bitacora->name = $user->name;
        $bitacora->actividad = $action;
        $bitacora->fechaHora = date('Y-m-d H:i:s');
        $bitacora->ip = $request->ip();
        $bitacora->save();
        //----------
        return redirect()->route('compra.index')->with('mensaje', 'Compra Actualizada Con Éxito.');
    }

    public function create_nota_ingreso($compra)
    {
        $notaIng = notaingreso::create([
            'idempleado' => $compra->idempleado,
            'total' => $compra->total,
            'idproveedor' => $compra->idproveedor,
            'fechaHora' => $compra->fechaHora,
        ]);

        $detallesCompra = DetalleCompra::where('idcompra', $compra->id)->get();

        foreach ($detallesCompra as $detalleCompra) {
            $productoAlmacen = ProductoAlmacen::where('producto_id',$detalleCompra->idproducto)->where('almacen_id', $detalleCompra->idalmacen)->first();
            if (!$productoAlmacen) {
                $productoAlmacen = ProductoAlmacen::create(['producto_id'=>$detalleCompra->idproducto,'almacen_id'=>$detalleCompra->idalmacen,'stock'=>0]);
            }
            $productoAlmacen->stock += $detalleCompra->cantidad;
            $productoAlmacen->save();
            
            detallenotaingreso::create(['idnotaing'=>$notaIng->id,
                                                    'idproductoalmacen'=>$productoAlmacen->id,
                                                    'cantidad'=>$detalleCompra->cantidad,
                                                    'costo'=>$detalleCompra->costo,
                                                    'total'=>$detalleCompra->total]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\notaingreso  $notaingreso
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $request = Request::capture();
        $notaIng = Compra::findOrFail($id);
        try {
            $notaIng->delete();
            //Bitacora
            $id2 = Auth::id();
            $user = User::where('id', $id2)->first();
            $action = "Eliminó un registro de una Compra";
            $bitacora = Bitacora::create();
            $bitacora->tipou = $user->tipo;
            $bitacora->name = $user->name;
            $bitacora->actividad = $action;
            $bitacora->fechaHora = date('Y-m-d H:i:s');
            $bitacora->ip = $request->ip();
            $bitacora->save();
            //----------
            return redirect()->route('compra.index')->with('message', 'Se han borrado los datos correctamente.');
        } catch (QueryException $e) {
            return redirect()->route('compra.index')->with('danger', 'Datos relacionados con otras tablas, imposible borrar datos.');
        }
    }
}
