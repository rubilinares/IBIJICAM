<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CamaSensor;
use App\Models\Cama;
use App\Models\Sensor;

class CamaSensorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $camas_sensores = CamaSensor::simplePaginate($paginado);
        $datos = CamaSensor::simplePaginate($paginado);
        return view('Cama_sensor/cama_sensor', ['camas_sensores' => $camas_sensores, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $camas = Cama::all();
        $sensores = Sensor::all();
        return view('Cama_sensor/registrar', ['camas' => $camas], ['sensores' => $sensores]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha_instalacion' => 'required|date',
            'cama_id' => 'required',
            'sensor_id' => 'required'
        ]);

        $cama_sensor = new CamaSensor();
        $cama_sensor->fecha_instalacion = $request->input('fecha_instalacion');
        $cama_sensor->cama_id = $request->input('cama_id');
        $cama_sensor->sensor_id = $request->input('sensor_id');
        $cama_sensor->save();

        return redirect('cama_sensor')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $cama_sensor = CamaSensor::find($id);
        $camas_sensores = CamaSensor::with('cama', 'sensor')->find($id);
        return view('Cama_sensor/mostrar', ['cama_sensor' => $cama_sensor, 'camas' => Cama::all(), 'sensores' => Sensor::all(), 'camas_sensores' => $camas_sensores]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cama_sensor = CamaSensor::find($id);
        return view('Cama_sensor/editar', ['cama_sensor' => $cama_sensor, 'camas' => Cama::all(), 'sensores' => Sensor::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha_instalacion' => 'required|date',
            'cama_id' => 'required',
            'sensor_id' => 'required'
        ]);

        $cama_sensor = CamaSensor::find($id);
        $cama_sensor->fecha_instalacion = $request->input('fecha_instalacion');
        $cama_sensor->cama_id = $request->input('cama_id');
        $cama_sensor->sensor_id = $request->input('sensor_id');
        $cama_sensor->save();

        return redirect('cama_sensor')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cama_sensor = CamaSensor::find($id);
        $cama_sensor->delete();

        return redirect("cama_sensor")->with('si_eliminar', 'Eliminado');
    }
}
