<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDetalleNotaBajaRequest;
use App\Http\Requests\UpdateDetalleNotaBajaRequest;
use App\Models\Almacen;
use App\Models\Bitacora;
use App\Models\detallenotabaja;
use App\Models\notabaja;
use App\Models\Persona;
use App\Models\Producto;
use App\Models\ProductoAlmacen;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

date_default_timezone_set('America/La_Paz');

class DetallenotabajaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    public function store(StoreDetalleNotaBajaRequest $request)
    {
        $productoAlmacen = ProductoAlmacen::where('producto_id',$request->idproducto)->where('almacen_id', $request->idalmacen)->first();
        if (!$productoAlmacen) {
            $productoAlmacen = ProductoAlmacen::create(['producto_id'=>$request->idproducto,'almacen_id'=>$request->idalmacen,'stock'=>0]);
        }
        $productoAlmacen->stock -= $request->cantidad;
        $productoAlmacen->save();
        
        $detalleNotaBaja = detallenotabaja::create(['idnotabaja'=>$request->idnotabaja,
                                                                'idproductoalmacen'=>$productoAlmacen->id,
                                                                'cantidad'=>$request->cantidad,
                                                                'costo'=>$request->costo,
                                                                'total'=>0,
                                                                'observacion'=>$request->observacion]);

        $detalleNotaBaja->total = $detalleNotaBaja->cantidad * $detalleNotaBaja->costo;
        $detalleNotaBaja->save();
        $notaBaja = notabaja::findOrFail($detalleNotaBaja->idnotabaja);
        $notaBaja->total = $notaBaja->total + $detalleNotaBaja->total;
        $notaBaja->save();
        //Bitacora
        $id2 = Auth::id();
        $user = User::where('id', $id2)->first();
        $action = "Se creó un registro de un detalle de nota de baja";
        $bitacora = Bitacora::create();
        $bitacora->tipou = $user->tipo;
        $bitacora->name = $user->name;
        $bitacora->actividad = $action;
        $bitacora->fechaHora = date('Y-m-d H:i:s');
        $bitacora->ip = $request->ip();
        $bitacora->save();
        //----------
        return redirect()->route('notaBaja.index')->with('mensaje', 'Producto agregado a la nota de baja.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\detallenotabaja  $detallenotabaja
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $notaBaja = notabaja::findOrFail($id);
        $productos = Producto::get();
        $almacenes = Almacen::get();
        return view('administrador.gestionar_detallenotabaja.create', compact('notaBaja', 'productos', 'almacenes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\detallenotabaja  $detallenotabaja
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $detalleNotaBaja = detallenotabaja::findOrFail($id);
        $productos = Producto::get();
        $almacenes = Almacen::get();
        return view('administrador.gestionar_detallenotabaja.edit', compact('detalleNotaBaja', 'productos', 'almacenes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\detallenotabaja  $detallenotabaja
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDetalleNotaBajaRequest $request, $id)
    {
        $detalleNotaBaja = detallenotabaja::findOrFail($id);
        $productoAlmacen = ProductoAlmacen::find($detalleNotaBaja->idproductoalmacen);
        $productoAlmacen->stock = $productoAlmacen->stock + $detalleNotaBaja->cantidad;
        $productoAlmacen->save();
        $notaBaja = notabaja::findOrFail($detalleNotaBaja->idnotabaja);
        $notaBaja->total = $notaBaja->total - $detalleNotaBaja->total;
        $notaBaja->save();
        $detalleNotaBaja->update($request->validated());
        $detalleNotaBaja->total = $detalleNotaBaja->cantidad * $detalleNotaBaja->costo;
        $detalleNotaBaja->save();
        $notaBaja->total = $notaBaja->total + $detalleNotaBaja->total;
        $notaBaja->save();
        $productoAlmacen = ProductoAlmacen::find($detalleNotaBaja->idproductoalmacen);
        $productoAlmacen->stock = $productoAlmacen->stock - $detalleNotaBaja->cantidad;
        $productoAlmacen->save();
        //Bitacora
        $id2 = Auth::id();
        $user = User::where('id', $id2)->first();
        $action = "Se actualizó el registro de un detalle de nota de baja";
        $bitacora = Bitacora::create();
        $bitacora->tipou = $user->tipo;
        $bitacora->name = $user->name;
        $bitacora->actividad = $action;
        $bitacora->fechaHora = date('Y-m-d H:i:s');
        $bitacora->ip = $request->ip();
        $bitacora->save();
        //----------
        return redirect()->route('notaBaja.index')->with('mensaje', 'Detalle Actualizado Con Éxito.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\detallenotabaja  $detallenotabaja
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $request = Request::capture();
        $detalleNotaBaja = detallenotabaja::findOrFail($id);
        try {
            $notaBaja = notabaja::findOrFail($detalleNotaBaja->idnotabaja);
            $notaBaja->total = $notaBaja->total - $detalleNotaBaja->total;
            $notaBaja->save();
            $productoAlmacen = ProductoAlmacen::find($detalleNotaBaja->idproductoalmacen);
            $productoAlmacen->stock = $productoAlmacen->stock + $detalleNotaBaja->cantidad;
            $productoAlmacen->save();
            $detalleNotaBaja->delete();
            //Bitacora
            $id2 = Auth::id();
            $user = User::where('id', $id2)->first();
            $action = "Eliminó un registro de un detalle de nota de baja";
            $bitacora = Bitacora::create();
            $bitacora->tipou = $user->tipo;
            $bitacora->name = $user->name;
            $bitacora->actividad = $action;
            $bitacora->fechaHora = date('Y-m-d H:i:s');
            $bitacora->ip = $request->ip();
            $bitacora->save();
            //----------
            return redirect()->route('notaBaja.index')->with('message', 'Se han borrado los datos correctamente.');
        } catch (QueryException $e) {
            return redirect()->route('notaBaja.index')->with('danger', 'Datos relacionados con otras tablas, imposible borrar datos.');
        }
    }
}
