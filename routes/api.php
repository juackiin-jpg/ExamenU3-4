<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CancionController;
use App\Http\Controllers\CantanteController;
use Illuminate\Support\Facades\Route;

Route::post('/registro', [AuthController::class, 'registrar']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('jwt')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/canciones', [CancionController::class, 'readAll']);
    Route::get('/canciones/obtener-duracion/{orden}', [CancionController::class, 'obtenerDuracion']);
    Route::get('/canciones/{id}', [CancionController::class, 'readOne']);
    Route::post('/canciones', [CancionController::class, 'store']);
    Route::put('/canciones/{id}', [CancionController::class, 'update']);
    Route::patch('/canciones/{id}/activo', [CancionController::class, 'toggleActive']);
    Route::delete('/canciones/{id}', [CancionController::class, 'delete']);

    Route::get('/cantantes', [CantanteController::class, 'readAll']);
    Route::get('/cantantes/{id}', [CantanteController::class, 'readOne']);
    Route::post('/cantantes', [CantanteController::class, 'store']);
    Route::put('/cantantes/{id}', [CantanteController::class, 'update']);
    Route::patch('/cantantes/{id}/activo', [CantanteController::class, 'toggleActive']);
    Route::delete('/cantantes/{id}', [CantanteController::class, 'delete']);
});
