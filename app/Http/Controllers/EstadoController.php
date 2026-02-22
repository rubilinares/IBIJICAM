<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estado;

class EstadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $estados = Estado::simplePaginate($paginado);
        $datos = Estado::simplePaginate($paginado);
        return view('Estado/estado', ['estados' => $estados, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Estado/registrar');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'estado' => 'required|max:50'
        ]);

        $estado = new Estado();
        $estado->estado = $request->input('estado');
        $estado->save();

        return redirect('estado')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $estado = Estado::find($id);
        $estados = Estado::all();
        return view('Estado/mostrar', ['estado' => $estado, 'estados' => $estados]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $estado = Estado::find($id);
        return view('Estado/editar', ['estado' => $estado]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|max:50'
        ]);

        $estado = Estado::find($id);
        $estado->estado = $request->input('estado');
        $estado->save();

        return redirect('estado')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $estado = Estado::find($id);
        $estado->delete();

        return redirect("estado")->with('si_eliminar', 'Eliminado');
    }
}
