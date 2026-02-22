<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Elemento;

class VentilacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $elementos = Elemento::all();
        return view('Ventilacion/ventilacion', ['elementos' => $elementos]);
    }

    public function actualizarBD(Request $request)
    {
        $numero = $request->input('numero');
        $estado = $request->input('estado');
        $nombre = 'Ventilación ' . $numero;
        $elemento = Elemento::where('elemento', $nombre)->first();
        $elemento->estado = $estado;
        $elemento->save();
    }


    
      public function apiventilacion()
{
    $ventilaciones = Elemento::where('elemento', 'LIKE', 'Ventilacion%')
        ->get(['elemento as nombre', 'estado', 'updated_at'])
        ->map(function ($item) {
            return [
                'nombre' => $item->nombre,
                'estado' => (int)$item->estado,
                'updated_at' => $item->updated_at,
            ];
        });

    if ($ventilaciones->isEmpty()) {
        return response()->json(['message' => 'No hay elementos de ventilacion disponibles']);
    }

    return response()->json($ventilaciones);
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
