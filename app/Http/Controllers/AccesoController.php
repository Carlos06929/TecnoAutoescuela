<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\Bitacora;
use App\Models\PageVisit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

date_default_timezone_set('America/La_Paz');

class AccesoController extends Controller
{
    public function show()
    {
        if(Auth::check()){
            return redirect('/home');
        }
        //Visitas
        $page = 'Login'; // Reemplaza con el nombre único de tu página
        $pageVisits = PageVisit::firstOrCreate(['page' => $page]);
        $pageVisitsCount = $pageVisits->visits;

        // Incrementa el contador
        $pageVisits->increment('visits');
        //
        return view('auth.login', compact('pageVisitsCount'));
    }
 
    public function login(LoginRequest $request)
    {
        $data = [];
        $credentials = $request->getCredentials();

        $email = $request->input('email');
        $user = User::where('email', $email)->first();

        // Verificar si el usuario existe
        if (!$user) {
            return redirect()->to('/login')
                ->withErrors(['email' => 'Email y/o contraseña incorrectos.'])
                ->withInput($request->except('password'));
        }
    
        // Verificar si el usuario está bloqueado
        if ($user->fecha_bloqueo && $user->fecha_bloqueo->diffInMinutes(now()) < 15) {
            return redirect()->to('/login')
                ->withErrors(['email' => 'Usuario bloqueado. Intente nuevamente más tarde.'])
                ->withInput($request->except('password'));
        }
    
        // Validar credenciales
        if (!Auth::validate($credentials)) {
            $user->intentos++;
    
            if ($user->intentos >= 3) {
                $user->fecha_bloqueo = now();
                $user->intentos = 3; // Asegurar que no supere este valor
            }
    
            $user->save();
    
            $errorMessage = $user->intentos >= 3
                ? 'Contraseña incorrecta. Usuario bloqueado por 1 minuto.'
                : 'Email y/o contraseña incorrectos.';
    
            return redirect()->to('/login')
                ->withErrors(['email' => $errorMessage])
                ->withInput($request->except('password'));
        }
    
        // Si las credenciales son válidas
        if ($user->fecha_bloqueo && $user->fecha_bloqueo->diffInMinutes(now()) >= 15) {
            $user->fecha_bloqueo = null;
        }else if($user->fecha_bloqueo != null){
            return redirect()->to('/login')
                ->withErrors(['email' => 'Usuario bloqueado. Intente nuevamente más tarde.'])
                ->withInput($request->except('password'));
        }
    
        // Restablecer intentos y guardar
        $user->intentos = 0;
        $user->save();

        $user = Auth::getProvider()->retrieveByCredentials($credentials);
        Auth::login($user);
        //Bitacora
        $action = "Inició de sesion";
        $Bitacora = Bitacora::create();
        $Bitacora->tipou = $user->tipo;
        $Bitacora->name = $user->name;
        $Bitacora->actividad = $action;
        $Bitacora->fechaHora = date('Y-m-d H:i:s');
        $Bitacora->ip = $request->ip();
        $Bitacora->save();
        //------------------------------------
        return $this->authenticated($request, $user);
    }

    public function authenticated(Request $request, $user)
    {
        return redirect('/home');
    }
}
