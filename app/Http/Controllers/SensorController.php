<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sensor;
use App\Models\TipoSensor;
use App\Models\Estado;

class SensorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $sensores = Sensor::simplePaginate($paginado);
        $datos = Sensor::simplePaginate($paginado);
        return view('Sensor/sensor', ['sensores' => $sensores, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipos_sensores = TipoSensor::all();
        $estados = Estado::all();
        return view('Sensor/registrar', ['tipos_sensores' => $tipos_sensores], ['estados' => $estados]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:50',
            'numero_serie' => 'required',
            'modelo' => 'required|max:50',
            'descripcion' => 'required|max:200',
            'topic' => 'required|max:50',
            'tipo_sensor_id' => 'required',
            'estado_id' => 'required'
        ]);

        $sensor = new Sensor();
        $sensor->nombre = $request->input('nombre');
        $sensor->numero_serie = $request->input('numero_serie');
        $sensor->modelo = $request->input('modelo');
        $sensor->descripcion = $request->input('descripcion');
        $sensor->topic = $request->input('topic');
        $sensor->tipo_sensor_id = $request->input('tipo_sensor_id');
        $sensor->estado_id = $request->input('estado_id');
        $sensor->save();

        return redirect('sensor')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $sensor = Sensor::find($id);
        $sensores = Sensor::with('tiposensor', 'estado')->find($id);
        return view('Sensor/mostrar', ['sensor' => $sensor, 'tipos_sensores' => TipoSensor::all(), 'estados' => Estado::all(), 'sensores' => $sensores]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $sensor = Sensor::find($id);
        return view('Sensor/editar', ['sensor' => $sensor, 'tipos_sensores' => TipoSensor::all(), 'estados' => Estado::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:50',
            'numero_serie' => 'required',
            'modelo' => 'required|max:50',
            'descripcion' => 'required|max:200',
            'topic' => 'required|max:50',
            'tipo_sensor_id' => 'required',
            'estado_id' => 'required'
        ]);

        $sensor = Sensor::find($id);
        $sensor->nombre = $request->input('nombre');
        $sensor->numero_serie = $request->input('numero_serie');
        $sensor->modelo = $request->input('modelo');
        $sensor->descripcion = $request->input('descripcion');
        $sensor->topic = $request->input('topic');
        $sensor->tipo_sensor_id = $request->input('tipo_sensor_id');
        $sensor->estado_id = $request->input('estado_id');
        $sensor->save();

        return redirect('sensor')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $sensor = Sensor::find($id);
        $sensor->delete();

        return redirect("sensor")->with('si_eliminar', 'Eliminado');
    }


























    
}
