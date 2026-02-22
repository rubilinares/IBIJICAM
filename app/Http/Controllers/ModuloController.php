<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Modulo;
use Illuminate\Http\Request;

class ModuloController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $modulos = Modulo::simplePaginate($paginado);
        $datos = Modulo::simplePaginate($paginado);
        return view('Modulo/modulo', ['modulos' => $modulos, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::all();
        return view('Modulo/registrar', ['categorias' => $categorias]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'modulo' => 'required|max:50',
            'categoria_id' => 'required'
        ]);

        $modulo = new Modulo();
        $modulo->modulo = $request->input('modulo');
        $modulo->categoria_id = $request->input('categoria_id');
        $modulo->save();

        return redirect('modulo')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $modulo = Modulo::find($id);
        $modulos = Modulo::with('categoria')->find($id);
        return view('Modulo/mostrar', ['modulo' => $modulo, 'modulos' => $modulos]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $modulo = Modulo::find($id);
        return view('Modulo/editar', ['modulo' => $modulo, 'categorias' => Categoria::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'modulo' => 'required|max:50',
            'categoria_id' => 'required'
        ]);

        $modulo = Modulo::find($id);
        $modulo->modulo = $request->input('modulo');
        $modulo->categoria_id = $request->input('categoria_id');
        $modulo->save();

        return redirect('modulo')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $modulo = Modulo::find($id);
        $modulo->delete();

        return redirect("modulo")->with('si_eliminar', 'Eliminado');
    }
}
