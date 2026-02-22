<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LecturaSensor;
use App\Models\Sensor;

class LecturaSensorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $lecturas_sensores = LecturaSensor::simplePaginate($paginado);
        $datos = LecturaSensor::simplePaginate($paginado);
        return view('Lectura_sensor/lectura_sensor', ['lecturas_sensores' => $lecturas_sensores, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sensores = Sensor::all();
        return view('Lectura_sensor/registrar', ['sensores' => $sensores]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'hora_lectura' => 'required',
            'valor' => 'required|max:50',
            'sensor_id' => 'required'
        ]);

        $lectura_sensor = new LecturaSensor();
        $lectura_sensor->fecha_inicio = $request->input('fecha_inicio');
        $lectura_sensor->hora_lectura = $request->input('hora_lectura');
        $lectura_sensor->valor = $request->input('valor');
        $lectura_sensor->sensor_id = $request->input('sensor_id');
        $lectura_sensor->save();

        return redirect('lectura_sensor')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $lectura_sensor = LecturaSensor::find($id);
        $lecturas_sensores = LecturaSensor::with('sensor')->find($id);
        return view('Lectura_sensor/mostrar', ['lectura_sensor' => $lectura_sensor, 'sensores' => Sensor::all(), 'lecturas_sensores' => $lecturas_sensores]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $lectura_sensor = LecturaSensor::find($id);
        return view('Lectura_sensor/editar', ['lectura_sensor' => $lectura_sensor, 'sensores' => Sensor::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'hora_lectura' => 'required',
            'valor' => 'required|max:50',
            'sensor_id' => 'required'
        ]);

        $lectura_sensor = LecturaSensor::find($id);
        $lectura_sensor->fecha_inicio = $request->input('fecha_inicio');
        $lectura_sensor->hora_lectura = $request->input('hora_lectura');
        $lectura_sensor->valor = $request->input('valor');
        $lectura_sensor->sensor_id = $request->input('sensor_id');
        $lectura_sensor->save();

        return redirect('lectura_sensor')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $lectura_sensor = LecturaSensor::find($id);
        $lectura_sensor->delete();

        return redirect("lectura_sensor")->with('si_eliminar', 'Eliminado');
    }
}
