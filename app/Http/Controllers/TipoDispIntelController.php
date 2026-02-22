<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoDispIntel;

class TipoDispIntelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $tipos_disps_intels = TipoDispIntel::simplePaginate($paginado);
        $datos = TipoDispIntel::simplePaginate($paginado);
        return view('Tipo_disp_intel/tipo_disp_intel', ['tipos_disps_intels' => $tipos_disps_intels, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Tipo_disp_intel/registrar');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|max:50'
        ]);

        $tipo_disp_intel = new TipoDispIntel();
        $tipo_disp_intel->tipo = $request->input('tipo');
        $tipo_disp_intel->save();

        return redirect('tipo_disp_intel')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $tipo_disp_intel = TipoDispIntel::find($id);
        $tipos_disps_intels = TipoDispIntel::all();
        return view('Tipo_disp_intel/mostrar', ['tipo_disp_intel' => $tipo_disp_intel, 'tipos_disps_intels' => $tipos_disps_intels]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tipo_disp_intel = TipoDispIntel::find($id);
        return view('Tipo_disp_intel/editar', ['tipo_disp_intel' => $tipo_disp_intel]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tipo' => 'required|max:50'
        ]);

        $tipo_disp_intel = TipoDispIntel::find($id);
        $tipo_disp_intel->tipo = $request->input('tipo');
        $tipo_disp_intel->save();

        return redirect('tipo_disp_intel')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tipo_disp_intel = TipoDispIntel::find($id);
        $tipo_disp_intel->delete();

        return redirect("tipo_disp_intel")->with('si_eliminar', 'Eliminado');
    }
}
