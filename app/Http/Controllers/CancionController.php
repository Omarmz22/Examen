<?php

namespace App\Http\Controllers;

use App\Models\Cancion;
use App\Models\Cantante;
use Illuminate\Http\Request;

class CancionController extends Controller
{
    public function index()
    {
        $canciones = Cancion::with('cantante')->get();
        return response()->json($canciones);
    }
   
    public function show($id)
    {
        $cancion = Cancion::with('cantante')->find($id);
        
        if (!$cancion) {
            return response()->json(['error' => 'No encontrada'], 404);
        }
        
        return response()->json($cancion);
    }

    public function store(Request $request)
    {
       
        $request->validate([
            'nombre' => 'required|unique:canciones',
            'cantante_id' => 'required|exists:cantantes,id',
            'duracion' => 'required|integer',
            'activo' => 'boolean'
        ]);
        
        $cancion = Cancion::create($request->all());
        
        return response()->json($cancion, 201);
    }

    public function update(Request $request, $id)
    {
        $cancion = Cancion::find($id);
        if (!$cancion) {
            return response()->json(['error' => 'No encontrada'], 404);
        }
        
        $request->validate([
            'nombre' => 'sometimes|unique:canciones,nombre,' . $id,
            'cantante_id' => 'sometimes|exists:cantantes,id',
            'duracion' => 'sometimes|integer',
            'activo' => 'sometimes|boolean'
        ]);
        $cancion->update($request->all());
        return response()->json($cancion);
    }

    public function destroy($id)
    {
        $cancion = Cancion::find($id);
        
        if (!$cancion) {
            return response()->json(['error' => 'No encontrada'], 404);
        }
        $cancion->delete();
        return response()->json(['mensaje' => 'Eliminada']);
    }
   
    public function obtenerPorDuracion($orden)
    {
    
        if ($orden != 'asc' && $orden != 'desc') {
            return response()->json(['error' => 'Use asc o desc'], 400);
        }
    
        $canciones = Cancion::with('cantante')
                           ->orderBy('duracion', $orden)
                           ->get();
        return response()->json($canciones);
    }
    
    public function cancionesPorCantante($cantanteId)
    {
        $canciones = Cancion::where('cantante_id', $cantanteId)
                           ->with('cantante')
                           ->get();
        return response()->json($canciones);
    }
}