<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoCultivo;

class TipoCultivoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $tipos_cultivos = TipoCultivo::simplePaginate($paginado);
        $datos = TipoCultivo::simplePaginate($paginado);
        return view('Tipo_cultivo/tipo_cultivo', ['tipos_cultivos' => $tipos_cultivos, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Tipo_cultivo/registrar');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|max:50'
        ]);

        $tipo_cultivo = new TipoCultivo();
        $tipo_cultivo->tipo = $request->input('tipo');
        $tipo_cultivo->save();

        return redirect('tipo_cultivo')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $tipo_cultivo = TipoCultivo::find($id);
        $tipos_cultivos = TipoCultivo::all();
        return view('Tipo_cultivo/mostrar', ['tipo_cultivo' => $tipo_cultivo, 'tipos_cultivos' => $tipos_cultivos]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tipo_cultivo = TipoCultivo::find($id);
        return view('Tipo_cultivo/editar', ['tipo_cultivo' => $tipo_cultivo]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tipo' => 'required|max:50'
        ]);

        $tipo_cultivo = TipoCultivo::find($id);
        $tipo_cultivo->tipo = $request->input('tipo');
        $tipo_cultivo->save();

        return redirect('tipo_cultivo')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tipo_cultivo = TipoCultivo::find($id);
        $tipo_cultivo->delete();

        return redirect("tipo_cultivo")->with('si_eliminar', 'Eliminado');
    }
}
