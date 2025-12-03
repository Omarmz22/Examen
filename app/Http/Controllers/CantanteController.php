<?php

namespace App\Http\Controllers;

use App\Models\Cantante;
use Illuminate\Http\Request;

class CantanteController extends Controller
{
    public function index()
    {
        $cantantes = Cantante::with('canciones')->get();
        return response()->json($cantantes);
    }

    public function show($id)
    {
        $cantante = Cantante::with('canciones')->find($id);
        
        if (!$cantante) {
            return response()->json(['error' => 'No encontrado'], 404);
        }
        
        return response()->json($cantante);
    }

    public function store(Request $request)
    {

        $request->validate([
            'nombre_artistico' => 'required|unique:cantantes',
            'fecha_nacimiento' => 'required|date',
            'activo' => 'boolean'
        ]);
        
        $cantante = Cantante::create($request->all());
        
        return response()->json($cantante, 201);
    }

    public function update(Request $request, $id)
    {
        $cantante = Cantante::find($id);
        
        if (!$cantante) {
            return response()->json(['error' => 'No encontrado'], 404);
        }
        
        $request->validate([
            'nombre_artistico' => 'sometimes|unique:cantantes,nombre_artistico,' . $id,
            'fecha_nacimiento' => 'sometimes|date',
            'activo' => 'sometimes|boolean'
        ]);
        
        $cantante->update($request->all());
        
        return response()->json($cantante);
    }

    public function destroy($id)
    {
        $cantante = Cantante::find($id);
        
        if (!$cantante) {
            return response()->json(['error' => 'No encontrado'], 404);
        }
        
        $cantante->delete();
        
        return response()->json(['mensaje' => 'Eliminado']);
    }
}