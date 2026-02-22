<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invernadero;
use Barryvdh\DomPDF\Facade\Pdf;

class InvernaderoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);
        $invernaderos = Invernadero::simplePaginate($paginado);
        $datos = Invernadero::simplePaginate($paginado);
        return view('Invernadero/invernadero', ['invernaderos' => $invernaderos, 'datos' => $datos, 'paginado' => $paginado]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Invernadero/registrar');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:50',
            'longitud' => 'required|max:20',
            'latitud' => 'required|max:20',
            'ancho' => 'required|max:20',
            'alto' => 'required|max:20',
            'largo' => 'required|max:20',
            'descripcion' => 'required|max:200'
        ]);

        $invernadero = new Invernadero();
        $invernadero->nombre = $request->input('nombre');
        $invernadero->longitud = $request->input('longitud');
        $invernadero->latitud = $request->input('latitud');
        $invernadero->ancho = $request->input('ancho');
        $invernadero->alto = $request->input('alto');
        $invernadero->largo = $request->input('largo');
        $invernadero->descripcion = $request->input('descripcion');
        $invernadero->save();

        return redirect('invernadero')->with('si_registrar', 'Registro guardado!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $invernadero = Invernadero::find($id);
        $invernaderos = Invernadero::all();
        return view('Invernadero/mostrar', ['invernadero' => $invernadero, 'invernaderos' => $invernaderos]);
        /*
        $camas = Cama::where('invernadero_id', $id)->get();
        return view('Invernadero/mostrar', ['invernadero' => $invernadero, 'camas' => $camas]);
        */
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $invernadero = Invernadero::find($id);
        return view('Invernadero/editar', ['invernadero' => $invernadero]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:50',
            'longitud' => 'required|max:20',
            'latitud' => 'required|max:20',
            'ancho' => 'required|max:20',
            'alto' => 'required|max:20',
            'largo' => 'required|max:20',
            'descripcion' => 'required|max:200'
        ]);

        $invernadero = Invernadero::find($id);
        $invernadero->nombre = $request->input('nombre');
        $invernadero->longitud = $request->input('longitud');
        $invernadero->latitud = $request->input('latitud');
        $invernadero->ancho = $request->input('ancho');
        $invernadero->alto = $request->input('alto');
        $invernadero->largo = $request->input('largo');
        $invernadero->descripcion = $request->input('descripcion');
        $invernadero->save();

        return redirect('invernadero')->with('si_editar', 'Registro modificado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $invernadero = Invernadero::find($id);
        $invernadero->delete();

        return redirect("invernadero")->with('si_eliminar', 'Eliminado');
    }

    public function pdf()
    {
        $invernaderos = Invernadero::all();
        $pdf = PDF::loadView('Invernadero/pdf', ['invernaderos' => $invernaderos])->setPaper('a4', 'landscape');
        return $pdf->stream('Invernadero/pdf');
    }
}
