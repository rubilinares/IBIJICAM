<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Extra;

class ExtraController extends Controller
{
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $extras = Extra::simplePaginate($paginado);
        $datos = Extra::simplePaginate($paginado);
        return view('Extra/extra', ['extras' => $extras, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Extra/registrar');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'extra' => 'required|max:255',
        ]);

        $extra = new Extra();
        $extra->extra = $request->input('extra');
        $extra->save();

        return redirect('extra')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $extra = Extra::find($id);
        $extras = Extra::all();
        return view('Extra/mostrar', ['extra' => $extra, 'extras' => $extras]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $extra = Extra::find($id);
        return view('Extra/editar', ['extra' => $extra]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'extra' => 'required|max:255',
        ]);

        $extra = Extra::find($id);
        $extra->extra = $request->input('extra');
        $extra->save();

        return redirect('extra')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $extra = Extra::find($id);
        $extra->delete();

        return redirect("extra")->with('si_eliminar', 'Eliminado');
    }
}
