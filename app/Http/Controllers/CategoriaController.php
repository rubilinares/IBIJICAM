<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $categorias = Categoria::simplePaginate($paginado);
        $datos = Categoria::simplePaginate($paginado);
        return view('Categoria/categoria', ['categorias' => $categorias, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Categoria/registrar');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'categoria' => 'required|max:50'
        ]);

        $categoria = new Categoria();
        $categoria->categoria = $request->input('categoria');
        $categoria->save();

        return redirect('categoria')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $categoria = Categoria::find($id);
        $categorias = Categoria::all();
        return view('Categoria/mostrar', ['categoria' => $categoria, 'categorias' => $categorias]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $categoria = Categoria::find($id);
        return view('Categoria/editar', ['categoria' => $categoria]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'categoria' => 'required|max:50'
        ]);

        $categoria = Categoria::find($id);
        $categoria->categoria = $request->input('categoria');
        $categoria->save();

        return redirect('categoria')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $categoria = Categoria::find($id);
        $categoria->delete();

        return redirect("categoria")->with('si_eliminar', 'Eliminado');
    }
}
