<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoSensor;

class TipoSensorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $tipos_sensores = TipoSensor::simplePaginate($paginado);
        $datos = TipoSensor::simplePaginate($paginado);
        return view('Tipo_sensor/tipo_sensor', ['tipos_sensores' => $tipos_sensores, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Tipo_sensor/registrar');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|max:50',
        ]);

        $tipo_sensor = new TipoSensor();
        $tipo_sensor->tipo = $request->input('tipo');
        $tipo_sensor->save();

        return redirect('tipo_sensor')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $tipo_sensor = TipoSensor::find($id);
        $tipos_sensores = TipoSensor::all();
        return view('Tipo_sensor/mostrar', ['tipo_sensor' => $tipo_sensor, 'tipos_sensores' => $tipos_sensores]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tipo_sensor = TipoSensor::find($id);
        return view('Tipo_sensor/editar', ['tipo_sensor' => $tipo_sensor]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tipo' => 'required|max:50'
        ]);

        $tipo_sensor = TipoSensor::find($id);
        $tipo_sensor->tipo = $request->input('tipo');
        $tipo_sensor->save();

        return redirect('tipo_sensor')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tipo_sensor = TipoSensor::find($id);
        $tipo_sensor->delete();

        return redirect("tipo_sensor")->with('si_eliminar', 'Eliminado');
    }
}
