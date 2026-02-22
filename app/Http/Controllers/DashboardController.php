<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DatoDHT11;
use App\Models\Invernadero;
use App\Models\Cama;
use App\Models\Cultivo;
use App\Models\Sensor;

class DashboardController extends Controller
{
    public function index()
{
    $conteo_invernadero = Invernadero::count();
    $conteo_cama = Cama::count();
    $conteo_cultivo = Cultivo::count();
    $conteo_sensor = Sensor::count();

    $ultimaLectura = DatoDHT11::orderBy('reading_time', 'desc')->first();

    dd($ultimaLectura); // <-- Esto mostrará la información y parará la ejecución

    return view('menu', compact('ultimaLectura', 'conteo_invernadero','conteo_cama', 'conteo_cultivo','conteo_sensor'));
}

}
