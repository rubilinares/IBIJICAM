<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DispIntel;
use App\Models\TipoDispIntel;
use App\Models\Cama;
use App\Models\Estado;

class DispIntelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $disps_intels = DispIntel::simplePaginate($paginado);
        $datos = DispIntel::simplePaginate($paginado);
        return view('Disp_intel/disp_intel', ['disps_intels' => $disps_intels, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipos_disps_intels = TipoDispIntel::all();
        $camas = Cama::all();
        $estados = Estado::all();
        return view('Disp_intel/registrar', ['tipos_disps_intels' => $tipos_disps_intels, 'camas' => $camas, 'estados' => $estados]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:50',
            'modelo' => 'required|max:50',
            'descripcion' => 'required|max:200',
            'alcance' => 'required|max:50',
            'topic' => 'required|max:50',
            'tipo_disp_intel_id' => 'required',
            'cama_id' => 'required',
            'estado_id' => 'required'
        ]);

        $disp_intel = new DispIntel();
        $disp_intel->nombre = $request->input('nombre');
        $disp_intel->modelo = $request->input('modelo');
        $disp_intel->descripcion = $request->input('descripcion');
        $disp_intel->alcance = $request->input('alcance');
        $disp_intel->topic = $request->input('topic');
        $disp_intel->tipo_disp_intel_id = $request->input('tipo_disp_intel_id');
        $disp_intel->cama_id = $request->input('cama_id');
        $disp_intel->estado_id = $request->input('estado_id');
        $disp_intel->save();

        return redirect('disp_intel')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $disp_intel = DispIntel::find($id);
        $disps_intels = DispIntel::with('tipodispintel', 'cama', 'estado')->find($id);
        return view('Disp_intel/mostrar', ['disp_intel' => $disp_intel, 'tipos_disps_intels' => TipoDispIntel::all(), 'camas' => Cama::all(), 'estados' => Estado::all(), 'disps_intels' => $disps_intels]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $disp_intel = DispIntel::find($id);
        return view('Disp_intel/editar', ['disp_intel' => $disp_intel, 'tipos_disps_intels' => TipoDispIntel::all(), 'camas' => Cama::all(), 'estados' => Estado::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:50',
            'modelo' => 'required|max:50',
            'descripcion' => 'required|max:200',
            'alcance' => 'required|max:50',
            'topic' => 'required|max:50',
            'tipo_disp_intel_id' => 'required',
            'cama_id' => 'required',
            'estado_id' => 'required'
        ]);

        $disp_intel = DispIntel::find($id);
        $disp_intel->nombre = $request->input('nombre');
        $disp_intel->modelo = $request->input('modelo');
        $disp_intel->descripcion = $request->input('descripcion');
        $disp_intel->alcance = $request->input('alcance');
        $disp_intel->topic = $request->input('topic');
        $disp_intel->tipo_disp_intel_id = $request->input('tipo_disp_intel_id');
        $disp_intel->cama_id = $request->input('cama_id');
        $disp_intel->estado_id = $request->input('estado_id');
        $disp_intel->save();

        return redirect('disp_intel')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $disp_intel = DispIntel::find($id);
        $disp_intel->delete();

        return redirect("disp_intel")->with('si_eliminar', 'Eliminado');
    }
}
