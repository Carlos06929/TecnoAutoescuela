<?php

namespace App\Http\Controllers;

use App\Models\Promocion;
use App\Http\Requests\StorePromocionRequest;
use App\Http\Requests\UpdatePromocionRequest;
use App\Mail\PromoMail;
use App\Models\Bitacora;
use App\Models\PageVisit;
use App\Models\Persona;
use App\Models\User;
use Faker\Provider\ar_EG\Person;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

date_default_timezone_set('America/La_Paz');

class PromocionController extends Controller
{
    function __construct()
    {
        $this->middleware('can:promociones.index', ['only' => 'index']);
        $this->middleware('can:promociones.create', ['only' => ['create', 'store']]);
        $this->middleware('can:promociones.update', ['only' => ['edit', 'update']]);
        $this->middleware('can:promociones.delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //Visitas
        $page = 'Promocion-Index'; // Reemplaza con el nombre único de tu página
        $pageVisits = PageVisit::firstOrCreate(['page' => $page]);
        $pageVisitsCount = $pageVisits->visits;

        // Incrementa el contador
        $pageVisits->increment('visits');
        //
        $promociones = Promocion::paginate(10);
        return view('administrador.gestionar_promociones.index', compact('promociones', 'pageVisitsCount'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('administrador.gestionar_promociones.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StorePromocionRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePromocionRequest $request)
    {
        Promocion::create($request->validated());
        //Bitacora
        $id2 = Auth::id();
        $user = User::where('id', $id2)->first();
        $action = "Creó una nueva promoción";
        $bitacora = Bitacora::create();
        $bitacora->tipou = $user->tipo;
        $bitacora->name = $user->name;
        $bitacora->actividad = $action;
        $bitacora->fechaHora = date('Y-m-d H:i:s');
        $bitacora->ip = $request->ip();
        $bitacora->save();
        //---------------
        return redirect('administrador/promociones')->with('message', 'Guardado exitosamente');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Promocion  $promocion
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Promocion  $promocion
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $promocion = Promocion::findOrFail($id);
        return view('administrador.gestionar_promociones.edit', compact('promocion'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdatePromocionRequest  $request
     * @param  \App\Models\Promocion  $promocion
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePromocionRequest $request, $id)
    {
        $promocion = Promocion::findOrFail($id);
        $promocion->update($request->validated());
        $promocion->save();
        //Bitacora
        $id2 = Auth::id();
        $user = User::where('id', $id2)->first();
        $action = "Editó el registro de una promoción";
        $bitacora = Bitacora::create();
        $bitacora->tipou = $user->tipo;
        $bitacora->name = $user->name;
        $bitacora->actividad = $action;
        $bitacora->fechaHora = date('Y-m-d H:i:s');
        $bitacora->ip = $request->ip();
        $bitacora->save();
        //---------------
        return redirect('administrador/promociones')->with('message', 'Actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Promocion  $promocion
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $request = Request::capture();
        $promocion = Promocion::findOrFail($id);
        try {
            $promocion->delete();
            //Bitacora
            $id2 = Auth::id();
            $user = User::where('id', $id2)->first();
            $action = "Eliminó una promoción";
            $bitacora = Bitacora::create();
            $bitacora->tipou = $user->tipo;
            $bitacora->name = $user->name;
            $bitacora->actividad = $action;
            $bitacora->fechaHora = date('Y-m-d H:i:s');
            $bitacora->ip = $request->ip();
            $bitacora->save();
            //---------------
            return redirect('administrador/promociones')->with('message', 'Se han borrado los datos correctamente.');
        } catch (QueryException $e) {
            return redirect('administrador/promociones')->with('danger', 'Datos relacionados con otras tablas, imposible borrar datos.');
        }
    }
}
