<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Invernadero;
use App\Models\Cama;
use App\Models\Cultivo;
use App\Models\Sensor;

class LoginController extends Controller
{
    public function register(Request $request)
    {
        //Validar los datos

        $user = new User();

        $user->user = $request->user;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        // $user->rol_id = 4;
        $user->save();

        Auth::login($user);

        return redirect(route('menu'));
    }
   public function login(Request $request)
{
    // Validación
    $credentials = [
        "email" => $request->email,
        "password" => $request->password,
        // "active" => true
    ];

    $remember = ($request->has('remember') ? true : false);

    if (Auth::attempt($credentials, $remember)) {
        $request->session()->regenerate();

        $nombre = Auth::user()->name;

        notify()->success("El mejor lugar para administrarte", "Hola $nombre, Bienvenido a SmartGreen");

        return redirect()->intended(route('menu'));
    } else {
        return redirect('login');
    }
}
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('login'));
    }
    public function menu()
    {
        $conteo_invernadero = Invernadero::count();
        $conteo_cama = Cama::count();
        $conteo_cultivo = Cultivo::count();
        $conteo_sensor = Sensor::count();
        return view('Menu/menu', ['conteo_invernadero' => $conteo_invernadero, 'conteo_cama' => $conteo_cama, 'conteo_cultivo' => $conteo_cultivo, 'conteo_sensor' => $conteo_sensor]);
    }
}