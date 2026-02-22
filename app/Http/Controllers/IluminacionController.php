<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Elemento;

class IluminacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $elementos = Elemento::all();
        return view('Iluminacion/iluminacion', ['elementos' => $elementos]);
    }

    public function actualizarBD(Request $request)
    {
        $numero = $request->input('numero');
        $estado = $request->input('estado');
        $nombre = 'Iluminación ' . $numero;
        $elemento = Elemento::where('elemento', $nombre)->first();
        $elemento->estado = $estado;
        $elemento->save();
    }

 public function apiIluminaciones()
{
    $iluminaciones = Elemento::where('elemento', 'LIKE', 'Iluminación%')
        ->get(['elemento as nombre', 'estado', 'updated_at'])
        ->map(function ($item) {
            return [
                'nombre' => $item->nombre,
                'estado' => (int)$item->estado,
                'updated_at' => $item->updated_at,
            ];
        });

    if ($iluminaciones->isEmpty()) {
        return response()->json(['message' => 'No hay elementos de iluminación disponibles']);
    }

    return response()->json($iluminaciones);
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
