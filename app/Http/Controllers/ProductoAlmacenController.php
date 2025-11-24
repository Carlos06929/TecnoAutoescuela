<?php

namespace App\Http\Controllers;

use App\Models\ProductoAlmacen;
use App\Http\Requests\StoreProductoAlmacenRequest;
use App\Http\Requests\UpdateProductoAlmacenRequest;
use App\Models\Almacen;
use App\Models\Bitacora;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductoAlmacenController extends Controller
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
     * @param  \App\Http\Requests\StoreProductoAlmacenRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreProductoAlmacenRequest $request)
    {
        $productoAlmacen = ProductoAlmacen::create($request->validated());
        //Bitacora
        $id2 = Auth::id();
        $user = User::where('id', $id2)->first();
        $action = "Se creó un registro el producto";
        $bitacora = Bitacora::create();
        $bitacora->tipou = $user->tipo;
        $bitacora->name = $user->name;
        $bitacora->actividad = $action;
        $bitacora->fechaHora = date('Y-m-d H:i:s');
        $bitacora->ip = $request->ip();
        $bitacora->save();
        //----------
        return redirect()->route('almacen.index')->with('mensaje', 'Producto agregado al almacen.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ProductoAlmacen  $productoAlmacen
     * @return \Illuminate\Http\Response
     */
    public function show($almacen_id)
    {
        $almacen = Almacen::findOrFail($almacen_id);
        $productos = Producto::get();
        return view('administrador.gestionar_producto_almacen.create', compact('almacen', 'productos'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ProductoAlmacen  $productoAlmacen
     * @return \Illuminate\Http\Response
     */
    public function edit(ProductoAlmacen $productoAlmacen)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateProductoAlmacenRequest  $request
     * @param  \App\Models\ProductoAlmacen  $productoAlmacen
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProductoAlmacenRequest $request, ProductoAlmacen $productoAlmacen)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ProductoAlmacen  $productoAlmacen
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $request = Request::capture();
        $productoAlmacen = ProductoAlmacen::findOrFail($id);
        try {
            $productoAlmacen->delete();
            //Bitacora
            $id2 = Auth::id();
            $user = User::where('id', $id2)->first();
            $action = "Eliminó el producto de un almacen";
            $bitacora = Bitacora::create();
            $bitacora->tipou = $user->tipo;
            $bitacora->name = $user->name;
            $bitacora->actividad = $action;
            $bitacora->fechaHora = date('Y-m-d H:i:s');
            $bitacora->ip = $request->ip();
            $bitacora->save();
            //----------
            return redirect()->route('almacen.index')->with('message', 'Se han borrado los datos correctamente.');
        } catch (QueryException $e) {
            return redirect()->route('almacen.index')->with('danger', 'Datos relacionados con otras tablas, imposible borrar datos.');
        }
    }
}
