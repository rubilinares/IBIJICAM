<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cultivo;
use App\Models\TipoCultivo;

class CultivoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $cultivos = Cultivo::simplePaginate($paginado);
        $datos = Cultivo::simplePaginate($paginado);
        return view('Cultivo/cultivo', ['cultivos' => $cultivos, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipos_cultivos = TipoCultivo::all();
        return view('Cultivo/registrar', ['tipos_cultivos' => $tipos_cultivos]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:50',
            'descripcion' => 'required|max:200',
            'min_humedad' => 'required|max:20',
            'max_humedad' => 'required|max:20',
            'min_luminosidad' => 'required|max:20',
            'max_luminosidad' => 'required|max:20',
            'min_temperatura' => 'required|max:20',
            'max_temperatura' => 'required|max:20',
            'tiempo_crecimiento' => 'required|max:50',
            'tiempo_vida' => 'required|max:50',
            'tipo_sembrado' => 'required|max:50',
            'imagen' => 'required|max:50',
            'tipo_cultivo_id' => 'required'
        ]);

        $cultivo = new Cultivo();
        $cultivo->nombre = $request->input('nombre');
        $cultivo->descripcion = $request->input('descripcion');
        $cultivo->min_humedad = $request->input('min_humedad');
        $cultivo->max_humedad = $request->input('max_humedad');
        $cultivo->min_luminosidad = $request->input('min_luminosidad');
        $cultivo->max_luminosidad = $request->input('max_luminosidad');
        $cultivo->min_temperatura = $request->input('min_temperatura');
        $cultivo->max_temperatura = $request->input('max_temperatura');
        $cultivo->tiempo_crecimiento = $request->input('tiempo_crecimiento');
        $cultivo->tiempo_vida = $request->input('tiempo_vida');
        $cultivo->tipo_sembrado = $request->input('tipo_sembrado');
        $cultivo->imagen = $request->input('imagen');
        $cultivo->tipo_cultivo_id = $request->input('tipo_cultivo_id');
        $cultivo->save();

        return redirect('cultivo')->with('si_registrar', 'Registro guardado!');

        
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $cultivo = Cultivo::find($id);
        $cultivos = Cultivo::with('tipocultivo')->find($id);
        return view('Cultivo/mostrar', ['cultivo' => $cultivo, 'tipos_cultivos' => TipoCultivo::all(), 'cultivos' => $cultivos]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cultivo = Cultivo::find($id);
        return view('Cultivo/editar', ['cultivo' => $cultivo, 'tipos_cultivos' => TipoCultivo::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:50',
            'descripcion' => 'required|max:200',
            'min_humedad' => 'required|max:20',
            'max_humedad' => 'required|max:20',
            'min_luminosidad' => 'required|max:20',
            'max_luminosidad' => 'required|max:20',
            'min_temperatura' => 'required|max:20',
            'max_temperatura' => 'required|max:20',
            'tiempo_crecimiento' => 'required|max:50',
            'tiempo_vida' => 'required|max:50',
            'tipo_sembrado' => 'required|max:50',
            'imagen' => 'required|max:50',
            'tipo_cultivo_id' => 'required'
        ]);

        $cultivo = Cultivo::find($id);
        $cultivo->nombre = $request->input('nombre');
        $cultivo->descripcion = $request->input('descripcion');
        $cultivo->min_humedad = $request->input('min_humedad');
        $cultivo->max_humedad = $request->input('max_humedad');
        $cultivo->min_luminosidad = $request->input('min_luminosidad');
        $cultivo->max_luminosidad = $request->input('max_luminosidad');
        $cultivo->min_temperatura = $request->input('min_temperatura');
        $cultivo->max_temperatura = $request->input('max_temperatura');
        $cultivo->tiempo_crecimiento = $request->input('tiempo_crecimiento');
        $cultivo->tiempo_vida = $request->input('tiempo_vida');
        $cultivo->tipo_sembrado = $request->input('tipo_sembrado');
        $cultivo->imagen = $request->input('imagen');
        $cultivo->tipo_cultivo_id = $request->input('tipo_cultivo_id');
        $cultivo->save();

        return redirect('cultivo')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cultivo = Cultivo::find($id);
        $cultivo->delete();

        return redirect("cultivo")->with('si_eliminar', 'Eliminado');
    }


public function apiCultivos()
{
    $cultivos = Cultivo::select(
        'nombre',
        'descripcion',
        'min_humedad',
        'max_humedad',
        'min_luminosidad',
        'max_luminosidad',
        'min_temperatura',
        'max_temperatura',
        'tiempo_crecimiento',
        'tiempo_vida',
        'tipo_sembrado',
        'imagen',
        'tipo_cultivo_id',
        'sensor_id',
        'updated_at'
    )
    ->get()
    ->map(function ($item) {
        return [
            'nombre' => $item->nombre,
            'descripcion' => $item->descripcion,
            'humedad' => [
                'min' => (int)$item->min_humedad,
                'max' => (int)$item->max_humedad,
            ],
            'luminosidad' => [
                'min' => (int)$item->min_luminosidad,
                'max' => (int)$item->max_luminosidad,
            ],
            'temperatura' => [
                'min' => (int)$item->min_temperatura,
                'max' => (int)$item->max_temperatura,
            ],
            'tiempo_crecimiento' => (int)$item->tiempo_crecimiento,
            'tiempo_vida' => (int)$item->tiempo_vida,
            'tipo_sembrado' => $item->tipo_sembrado,
            'imagen' => $item->imagen,
            'tipo_cultivo_id' => (int)$item->tipo_cultivo_id,
            'sensor_id' => (int)$item->sensor_id,
            'updated_at' => $item->updated_at,
        ];
    });

    if ($cultivos->isEmpty()) {
        return response()->json(['message' => 'No hay cultivos disponibles']);
    }

    return response()->json($cultivos);
}














}


