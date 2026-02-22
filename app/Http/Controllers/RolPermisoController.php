<?php

namespace App\Http\Controllers;

use App\Models\Permiso;
use App\Models\Rol;
use App\Models\RolPermiso;
use Illuminate\Http\Request;

class RolPermisoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $roles_permisos = RolPermiso::simplePaginate($paginado);
        $datos = RolPermiso::simplePaginate($paginado);
        return view('Rol_permiso/rol_permiso', ['roles_permisos' => $roles_permisos, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Rol::all();
        $permisos = Permiso::all();
        return view('Rol_permiso/registrar', ['roles' => $roles], ['permisos' => $permisos]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'rol_id' => 'required',
            'permiso_id' => 'required'
        ]);

        $rol_permiso = new RolPermiso();
        $rol_permiso->rol_id = $request->input('rol_id');
        $rol_permiso->permiso_id = $request->input('permiso_id');
        $rol_permiso->save();

        return redirect('rol_permiso')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $rol_permiso = RolPermiso::find($id);
        $roles_permisos = RolPermiso::with('rol', 'permiso')->find($id);
        return view('rol_permiso/mostrar', ['rol_permiso' => $rol_permiso, 'roles' => Rol::all(), 'permisos' => Permiso::all(), 'roles_permisos' => $roles_permisos]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $rol_permiso = RolPermiso::find($id);
        return view('Rol_permiso/editar', ['rol_permiso' => $rol_permiso, 'roles' => Rol::all(), 'permisos' => Permiso::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'rol_id' => 'required',
            'permiso_id' => 'required'
        ]);

        $rol_permiso = RolPermiso::find($id);
        $rol_permiso->rol_id = $request->input('rol_id');
        $rol_permiso->permiso_id = $request->input('permiso_id');
        $rol_permiso->save();

        return redirect('rol_permiso')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $rol_permiso = RolPermiso::find($id);
        $rol_permiso->delete();

        return redirect("rol_permiso")->with('si_eliminar', 'Eliminado');
    }
}
