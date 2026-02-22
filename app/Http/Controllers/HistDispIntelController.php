<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HistDispIntel;
use App\Models\DispIntel;

class HistDispIntelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $histos_disps_intels = HistDispIntel::simplePaginate($paginado);
        $datos = HistDispIntel::simplePaginate($paginado);
        return view('Hist_disp_intel/hist_disp_intel', ['histos_disps_intels' => $histos_disps_intels, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $disps_intels = DispIntel::all();
        return view('Hist_disp_intel/registrar', ['disps_intels' => $disps_intels]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'hora' => 'required',
            'valor' => 'required|max:50',
            'disp_intel_id' => 'required'
        ]);

        $hist_disp_intel = new HistDispIntel();
        $hist_disp_intel->fecha_inicio = $request->input('fecha_inicio');
        $hist_disp_intel->hora = $request->input('hora');
        $hist_disp_intel->valor = $request->input('valor');
        $hist_disp_intel->disp_intel_id = $request->input('disp_intel_id');
        $hist_disp_intel->save();

        return redirect('hist_disp_intel')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $hist_disp_intel = HistDispIntel::find($id);
        $histos_disps_intels = HistDispIntel::with('dispintel')->find($id);
        return view('Hist_disp_intel/mostrar', ['hist_disp_intel' => $hist_disp_intel, 'disps_intels' => DispIntel::all(), 'histos_disps_intels' => $histos_disps_intels]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $hist_disp_intel = HistDispIntel::find($id);
        return view('Hist_disp_intel/editar', ['hist_disp_intel' => $hist_disp_intel, 'disps_intels' => DispIntel::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'hora' => 'required',
            'valor' => 'required|max:50',
            'disp_intel_id' => 'required'
        ]);

        $hist_disp_intel = HistDispIntel::find($id);
        $hist_disp_intel->fecha_inicio = $request->input('fecha_inicio');
        $hist_disp_intel->hora = $request->input('hora');
        $hist_disp_intel->valor = $request->input('valor');
        $hist_disp_intel->disp_intel_id = $request->input('disp_intel_id');
        $hist_disp_intel->save();

        return redirect('hist_disp_intel')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $hist_disp_intel = HistDispIntel::find($id);
        $hist_disp_intel->delete();

        return redirect("hist_disp_intel")->with('si_eliminar', 'Eliminado');
    }
}
