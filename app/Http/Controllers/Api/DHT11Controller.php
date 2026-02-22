<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DthReading;
use Illuminate\Http\Request;

class DHT11Controller extends Controller
{
   
    public function index()
{
    $temperatures = DthReading::where('sensor_id', 5)
                    ->orderBy('hora_lectura', 'desc')
                    ->limit(100)
                    ->get(['valor as temperature', 'hora_lectura']);

    $humidities = DthReading::where('sensor_id', 7)
                    ->orderBy('hora_lectura', 'desc')
                    ->limit(100)
                    ->get(['valor as humidity', 'hora_lectura']);

    return response()->json([
        'success' => true,
        'message' => 'Últimas lecturas de temperatura y humedad',
        'data' => [
            'temperatures' => $temperatures,
            'humidities' => $humidities
        ]
    ]);
}


    /**
     * Obtiene el último registro del sensor DHT11.
     */
    public function latest()
{
    $temperature = DthReading::where('sensor_id', 5)
                    ->orderBy('hora_lectura', 'desc')
                    ->first();

    $humidity = DthReading::where('sensor_id', 7)
                    ->orderBy('hora_lectura', 'desc')
                    ->first();

    return response()->json([
        'success' => true,
        'message' => 'Últimas lecturas de temperatura y humedad',
        'data' => [
            'temperature' => $temperature ? $temperature->valor : null,
            'humidity' => $humidity ? $humidity->valor : null,
            'reading_timete' => $temperature ? $temperature->hora_lectura : null,
            'reading_timehu' => $humidity ? $humidity->hora_lectura : null,
        ]
    ]);
}

}