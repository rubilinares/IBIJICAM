<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $roles = Rol::simplePaginate($paginado);
        $datos = Rol::simplePaginate($paginado);
        return view('Rol/rol', ['roles' => $roles, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Rol/registrar');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'rol' => 'required|max:50'
        ]);

        $rol = new Rol();
        $rol->rol = $request->input('rol');
        $rol->save();

        return redirect('rol')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $rol = Rol::find($id);
        $roles = Rol::all();
        // $permiso= Cama::Select('select idpermiso, permiso from rol inn..... where idrol=1')->get()
        return view('Rol/mostrar', ['rol' => $rol, 'roles' => $roles]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $rol = Rol::find($id);
        return view('Rol/editar', ['rol' => $rol]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'rol' => 'required|max:50'
        ]);

        $rol = Rol::find($id);
        $rol->rol = $request->input('rol');
        $rol->save();

        return redirect('rol')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $rol = Rol::find($id);
        $rol->delete();

        return redirect("rol")->with('si_eliminar', 'Eliminado');
    }
}
