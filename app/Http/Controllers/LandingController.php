<?php

namespace App\Http\Controllers;

use App\Models\LandingPage;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $landings = LandingPage::simplePaginate($paginado);
        $datos = LandingPage::simplePaginate($paginado);
        return view('Landing/landing', ['landings' => $landings, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $landings = LandingPage::all();
        return view('Landing/registrar', ['landings' => $landings]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'imagen' => 'required|image|mimes:jpg,jpeg,png,svg,webp,avif|max:5120',
            'titulo' => 'required|max:255',
            'descripcion' => 'required|max:255',
            'boton' => 'required|max:255',
        ]);

        $landing = new LandingPage();
        if ($imagen = $request->file('imagen')) {
            $ruta = 'image/';
            $archivo = date('YmdHis').".".$imagen->getClientOriginalExtension();
            $imagen->move($ruta, $archivo);
            $landing['imagen'] = "$archivo";
        }
        $landing->titulo = $request->input('titulo');
        $landing->descripcion = $request->input('descripcion');
        $landing->boton = $request->input('boton');
        $landing->save();

        return redirect('landing')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $landing = LandingPage::find($id);
        return view('Landing/mostrar', ['landing' => $landing]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $landing = LandingPage::find($id);
        return view('Landing/editar', ['landing' => $landing]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'imagen' => 'image|mimes:jpg,jpeg,png,svg,webp,avif|max:5120',
            'titulo' => 'required|max:255',
            'descripcion' => 'required|max:255',
            'boton' => 'required|max:255',
        ]);

        $landing = LandingPage::find($id);
        if ($imagen = $request->file('imagen')) {
            $ruta = 'image/';
            $archivo = date('YmdHis').".".$imagen->getClientOriginalExtension();
            $imagen->move($ruta, $archivo);
            $landing['imagen'] = "$archivo";
        } else {
            unset($landing['imagen']);
        }
        $landing->titulo = $request->input('titulo');
        $landing->descripcion = $request->input('descripcion');
        $landing->boton = $request->input('boton');
        $landing->save();

        return redirect('landing')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $landing = LandingPage::find($id);
        $landing->delete();

        return redirect("landing")->with('si_eliminar', 'Eliminado');
    }

    public function landing()
    {
        $landings = LandingPage::all();
        /*
        $landings->take(3); // Toma los primeros 3 registros
        ----------------------------------
        $landings->splice(3); // Toma todos los registros después del registro 3
        ----------------------------------
        $landings->skip(12)->take(4); // Se salta los primeros 12 registros y usa los 4 siguientes (13 - 16)
        ----------------------------------
        $rango = range(13, 16); // Guardamos un rango de números en una variable

        $landings->reject(function ($landing) use ($rango) { // $landing es una variable que se crea y utilizamos la variable $rango
            return in_array($landing->id, $rango); // retornamos en un array todos los registros que no esten dentro del rango
        });
        ----------------------------------
        */
        return view('Menu/landing', ['carusel_uno' => $landings->take(3), 'otras_landings' => $landings->splice(3)]);
    }
}
