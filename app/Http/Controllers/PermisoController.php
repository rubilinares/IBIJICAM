<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Modulo;
use App\Models\Permiso;
use Illuminate\Http\Request;

class PermisoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $permisos = Permiso::simplePaginate($paginado);
        $datos = Permiso::simplePaginate($paginado);
        return view('Permiso/permiso', ['permisos' => $permisos, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::all();
        $modulos = Modulo::all();
        return view('Permiso/registrar', ['categorias' => $categorias, 'modulos' => $modulos]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'permiso' => 'required|max: 50',
            'descripcion' => 'required|max: 200',
            'categoria_id' => 'required',
            'modulo_id' => 'required',
        ]);

        $permiso = new Permiso();
        $permiso->permiso = $request->input('permiso');
        $permiso->descripcion = $request->input('descripcion');
        $permiso->categoria_id = $request->input('categoria_id');
        $permiso->modulo_id = $request->input('modulo_id');
        $permiso->save();

        return redirect('permiso')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $permiso = Permiso::find($id);
        $permisos = Permiso::with('categoria', 'modulo')->find($id);
        return view('Permiso/mostrar', ['permiso' => $permiso, 'categorias' => Categoria::all(), 'modulos' => Modulo::all(), 'permisos' => $permisos]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $permiso = Permiso::find($id);
        return view('Permiso/editar', ['permiso' => $permiso, 'categorias' => Categoria::all(), 'modulos' => Modulo::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'permiso' => 'required|max: 50',
            'descripcion' => 'required|max: 200',
            'categoria_id' => 'required',
            'modulo_id' => 'required',
        ]);

        $permiso = Permiso::find($id);
        $permiso->permiso = $request->input('permiso');
        $permiso->descripcion = $request->input('descripcion');
        $permiso->categoria_id = $request->input('categoria_id');
        $permiso->modulo_id = $request->input('modulo_id');
        $permiso->save();

        return redirect('permiso')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $permiso = Permiso::find($id);
        $permiso->delete();

        return redirect("permiso")->with('si_eliminar', 'Eliminado');
    }
}
