<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CantanteController;
use App\Http\Controllers\CancionController;

Route::get('/', function () {
    return response()->json([
        'mensaje' => 'API de Música funcionando',
        'endpoints' => [
            'GET /api/cantantes' => 'Listar cantantes',
            'POST /api/cantantes' => 'Crear cantante',
            'GET /api/canciones' => 'Listar canciones',
            'POST /api/canciones' => 'Crear canción',
            'GET /api/canciones/obtener-duracion/asc' => 'Orden ascendente por duración',
            'GET /api/canciones/obtener-duracion/desc' => 'Orden descendente por duración'
        ]
    ]);
});

Route::prefix('cantantes')->group(function () {
    Route::get('/', [CantanteController::class, 'index']);          
    Route::post('/', [CantanteController::class, 'store']);         
    Route::get('/{id}', [CantanteController::class, 'show']);       
    Route::put('/{id}', [CantanteController::class, 'update']);     
    Route::delete('/{id}', [CantanteController::class, 'destroy']); 
    
    
    Route::get('/{id}/canciones', [CancionController::class, 'cancionesPorCantante']);
});
 
Route::prefix('canciones')->group(function () {
    Route::get('/', [CancionController::class, 'index']);           
    Route::post('/', [CancionController::class, 'store']);          
    Route::get('/{id}', [CancionController::class, 'show']);        
    Route::put('/{id}', [CancionController::class, 'update']);      
    Route::delete('/{id}', [CancionController::class, 'destroy']);  
    
    Route::get('/obtener-duracion/{orden}', [CancionController::class, 'obtenerPorDuracion'])
        ->where('orden', 'asc|desc');
});