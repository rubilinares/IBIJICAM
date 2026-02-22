<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cama;
use App\Models\Invernadero;

class CamaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $camas = Cama::simplePaginate($paginado);
        $datos = Cama::simplePaginate($paginado);
        return view('Cama/cama', ['camas' => $camas, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $invernaderos = Invernadero::all();
        return view('Cama/registrar', ['invernaderos' => $invernaderos]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:50',
            'largo' => 'required|max:20',
            'ancho' => 'required|max:20',
            'invernadero_id' => 'required'
        ]);

        $cama = new Cama();
        $cama->nombre = $request->input('nombre');
        $cama->largo = $request->input('largo');
        $cama->ancho = $request->input('ancho');
        $cama->invernadero_id = $request->input('invernadero_id');
        $cama->save();

        return redirect('cama')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $cama = Cama::find($id);
        $camas = Cama::with('invernadero')->find($id);
        return view('Cama/mostrar', ['cama' => $cama, 'camas' => $camas]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cama = Cama::find($id);
        return view('Cama/editar', ['cama' => $cama, 'invernaderos' => Invernadero::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:50',
            'largo' => 'required|max:20',
            'ancho' => 'required|max:20',
            'invernadero_id' => 'required'
        ]);

        $cama = Cama::find($id);
        $cama->nombre = $request->input('nombre');
        $cama->largo = $request->input('largo');
        $cama->ancho = $request->input('ancho');
        $cama->invernadero_id = $request->input('invernadero_id');
        $cama->save();

        return redirect('cama')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cama = Cama::find($id);
        $cama->delete();

        return redirect("cama")->with('si_eliminar', 'Eliminado');
    }
}
