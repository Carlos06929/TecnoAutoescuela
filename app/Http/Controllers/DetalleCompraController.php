<?php

namespace App\Http\Controllers;

use App\Models\Almacen;
use App\Models\detallenotaingreso;
use Illuminate\Http\Request;
use App\Models\Producto;
use App\Http\Controllers\ProductoController;
use App\Http\Requests\ProductoFormRequest;
use App\Http\Requests\StoreDetalleCompraRequest;
use App\Http\Requests\UpdateDetalleCompraRequest;
use App\Models\Bitacora;
use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\detallenotabaja;
use App\Models\notaingreso;
use App\Models\Persona;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

date_default_timezone_set('America/La_Paz');

class DetalleCompraController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
        $notaIng = Compra::findOrFail($id);
        $productos = Producto::get();
        $almacenes = Almacen::get();
        return view('administrador.gestionar_detalle_compra.create', compact('notaIng', 'productos', 'almacenes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(StoreDetalleCompraRequest $request)
    {
        $detalleNotaIng = DetalleCompra::create($request->validated());
        $detalleNotaIng->total = $detalleNotaIng->cantidad * $detalleNotaIng->costo;
        $detalleNotaIng->save();
        $notaIng = Compra::findOrFail($detalleNotaIng->idcompra);
        $notaIng->total = $notaIng->total + $detalleNotaIng->total;
        $notaIng->save();
        //$producto = Producto::findOrFail($detalleNotaIng->idproducto);
        //$producto->stock = $producto->stock + $detalleNotaIng->cantidad;
        //$producto->save();
        //Bitacora
        $id2 = Auth::id();
        $user = User::where('id', $id2)->first();
        $action = "Se creó un registro de un detalle de compra";
        $bitacora = Bitacora::create();
        $bitacora->tipou = $user->tipo;
        $bitacora->name = $user->name;
        $bitacora->actividad = $action;
        $bitacora->fechaHora = date('Y-m-d H:i:s');
        $bitacora->ip = $request->ip();
        $bitacora->save();
        //----------
        return redirect()->route('compra.index')->with('mensaje', 'Producto agregado a la compra.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\detallenotaingreso  $detallenotaingreso
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\detallenotaingreso  $detallenotaingreso
     * @return \Illuminate\Http\Response
     */

    public function edit($id)
    {
        $detalleNotaIng = DetalleCompra::findOrFail($id);
        $productos = Producto::get();
        return view('administrador.gestionar_detalle_compra.edit', compact('detalleNotaIng', 'productos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\detallenotaingreso  $detallenotaingreso
     * @return \Illuminate\Http\Response
     */

    public function update(UpdateDetalleCompraRequest $request, $id)
    {
        $detalleNotaIng = DetalleCompra::findOrFail($id);
        //$producto = Producto::findOrFail($detalleNotaIng->idproducto);
        //$producto->stock = $producto->stock - $detalleNotaIng->cantidad;
        //$producto->save();
        $notaIng = Compra::findOrFail($detalleNotaIng->idcompra);
        $notaIng->total = $notaIng->total - $detalleNotaIng->total;
        $notaIng->save();
        $detalleNotaIng->update($request->validated());
        $detalleNotaIng->total = $detalleNotaIng->cantidad * $detalleNotaIng->costo;
        $detalleNotaIng->save();
        $notaIng->total = $notaIng->total + $detalleNotaIng->total;
        $notaIng->save();
        //$producto = Producto::findOrFail($detalleNotaIng->idproducto);
        //$producto->stock = $producto->stock + $detalleNotaIng->cantidad;
        //$producto->save();
        //Bitacora
        $id2 = Auth::id();
        $user = User::where('id', $id2)->first();
        $action = "Se actualizó el registro de un detalle de compra";
        $bitacora = Bitacora::create();
        $bitacora->tipou = $user->tipo;
        $bitacora->name = $user->name;
        $bitacora->actividad = $action;
        $bitacora->fechaHora = date('Y-m-d H:i:s');
        $bitacora->ip = $request->ip();
        $bitacora->save();
        //----------
        return redirect()->route('compra.index')->with('mensaje', 'Detalle Actualizado Con Éxito.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\detallenotaingreso  $detallenotaingreso
     * @return \Illuminate\Http\Response
     */

    public function destroy($id)
    {
        $request = Request::capture();
        $detalleNotaIng = DetalleCompra::findOrFail($id);
        try {
            $notaIng = Compra::findOrFail($detalleNotaIng->idcompra);
            $notaIng->total = $notaIng->total - $detalleNotaIng->total;
            $notaIng->save();
            //$producto = Producto::findOrFail($detalleNotaIng->idproducto);
            //$producto->stock = $producto->stock - $detalleNotaIng->cantidad;
            //$producto->save();
            $detalleNotaIng->delete();
            //Bitacora
            $id2 = Auth::id();
            $user = User::where('id', $id2)->first();
            $action = "Eliminó un registro de un detalle de compra";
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
