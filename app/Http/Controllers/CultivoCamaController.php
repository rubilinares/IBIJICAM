<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CultivoCama;
use App\Models\Cultivo;
use App\Models\Cama;

class CultivoCamaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $cultivos_camas = CultivoCama::simplePaginate($paginado);
        $datos = CultivoCama::simplePaginate($paginado);
        return view('Cultivo_cama/cultivo_cama', ['cultivos_camas' => $cultivos_camas, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cultivos = Cultivo::all();
        $camas = Cama::all();
        return view('Cultivo_cama/registrar', ['cultivos' => $cultivos], ['camas' => $camas]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha_siembra' => 'required|date',
            'fecha_cosecha' => 'required|date',
            'ubicacion_cama' => 'required|max:50',
            'cultivo_id' => 'required',
            'cama_id' => 'required'
        ]);

        $cultivo_cama = new CultivoCama();
        $cultivo_cama->fecha_siembra = $request->input('fecha_siembra');
        $cultivo_cama->fecha_cosecha = $request->input('fecha_cosecha');
        $cultivo_cama->ubicacion_cama = $request->input('ubicacion_cama');
        $cultivo_cama->cultivo_id = $request->input('cultivo_id');
        $cultivo_cama->cama_id = $request->input('cama_id');
        $cultivo_cama->save();

        return redirect('cultivo_cama')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $cultivo_cama = CultivoCama::find($id);
        $cultivos_camas = CultivoCama::with('cultivo', 'cama')->find($id);
        return view('Cultivo_cama/mostrar', ['cultivo_cama' => $cultivo_cama, 'cultivos' => Cultivo::all(), 'camas' => Cama::all(), 'cultivos_camas' => $cultivos_camas]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cultivo_cama = CultivoCama::find($id);
        return view('Cultivo_cama/editar', ['cultivo_cama' => $cultivo_cama, 'cultivos' => Cultivo::all(), 'camas' => Cama::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha_siembra' => 'required|date',
            'fecha_cosecha' => 'required|date',
            'ubicacion_cama' => 'required|max:50',
            'cultivo_id' => 'required',
            'cama_id' => 'required'
        ]);

        $cultivo_cama = CultivoCama::find($id);
        $cultivo_cama->fecha_siembra = $request->input('fecha_siembra');
        $cultivo_cama->fecha_cosecha = $request->input('fecha_cosecha');
        $cultivo_cama->ubicacion_cama = $request->input('ubicacion_cama');
        $cultivo_cama->cultivo_id = $request->input('cultivo_id');
        $cultivo_cama->cama_id = $request->input('cama_id');
        $cultivo_cama->save();

        return redirect('cultivo_cama')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cultivo_cama = CultivoCama::find($id);
        $cultivo_cama->delete();

        return redirect("cultivo_cama")->with('si_eliminar', 'Eliminado');
    }
}
