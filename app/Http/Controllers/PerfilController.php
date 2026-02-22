<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Archivo;

class PerfilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $archivos = Archivo::all();
        return view('Perfil/perfil', ['archivos' => $archivos]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $usuario = User::find($id);
        $archivos = Archivo::all();
        return view('Perfil/editar', ['usuario' => $usuario, 'archivos' => $archivos]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => 'image|mimes:jpg,jpeg,png,svg,webp,avif|max:5120',
            'user' => 'required|max:255',
            'name' => 'max:255',
            'facebook' => 'max:255',
            'github' => 'max:255',
            'linkedin' => 'max:255',
            'email' => 'max:255',
            'street' => 'max:255',
            'number' => 'max:255',
            'intersection' => 'max:255',
            'suburb' => 'max:255',
            'town' => 'max:255',
            'postal_code' => 'max:255',
            'profession' => 'max:255',
            'description' => 'max:255',
            'telephone' => 'max:255',
            'archivos.*' => 'nullable|mimes:doc,docx,xls,xlsx,pdf|max:5120'
        ]);

        $usuario = User::find($id);
        if ($imagen = $request->file('image')) {
            $ruta = 'image/';
            $archivo = date('YmdHis').".".$imagen->getClientOriginalExtension();
            $imagen->move($ruta, $archivo);
            $usuario['image'] = "$archivo";
        } else {
            unset($usuario['image']);
        }
        $usuario->user = $request->input('user');
        $usuario->name = $request->input('name');
        $usuario->facebook = $request->input('facebook');
        $usuario->github = $request->input('github');
        $usuario->linkedin = $request->input('linkedin');
        $usuario->email = $request->input('email');
        $usuario->street = $request->input('street');
        $usuario->number = $request->input('number');
        $usuario->intersection = $request->input('intersection');
        $usuario->suburb = $request->input('suburb');
        $usuario->town = $request->input('town');
        $usuario->postal_code = $request->input('postal_code');
        $usuario->profession = $request->input('profession');
        $usuario->description = $request->input('description');
        $usuario->telephone = $request->input('telephone');
        $usuario->save();

        if ($request->hasFile('archivos')) {
            foreach ($request->file('archivos') as $archivo) {
                $nombre = $archivo->getClientOriginalName();
                $bytes = $archivo->getSize();
                $ruta = 'files/';
                $nickname = date('YmdHis'). "_". uniqid(). ".". $archivo->getClientOriginalExtension();
                $archivo->move($ruta, $nickname);

                $peso = '';
                $decimals = 2;
                if ($bytes === 0) {
                    $peso = '0 Bytes';
                } else {
                    $k = 1024;
                    $sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];
                    $i = floor(log($bytes, $k));

                    $peso = round($bytes / pow($k, $i), $decimals) . ' ' . $sizes[$i];
                }

                $usuario->archivos()->create([
                    'nombre' => $nombre,
                    'ruta' => $ruta.$nickname,
                    'peso' => $peso,
                    'user_id' => $usuario->id,
                ]);
            }
        }

        return redirect('perfil')->with('si_editar', 'Registro modificado!');
        // return redirect()->route('Perfil/perfil);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $archivo = Archivo::find($id);
        $archivo->delete();

        return redirect("perfil")->with('si_eliminar', 'Eliminado');
    }
}
