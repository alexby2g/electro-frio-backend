<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\ServicioController;

// CLIENTES
Route::get('/clientes', [ClienteController::class, 'index']);
Route::post('/clientes', [ClienteController::class, 'store']);
Route::get('/clientes/{cliente}', [ClienteController::class, 'show']);
Route::put('/clientes/{cliente}', [ClienteController::class, 'update']);
Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy']);

// SERVICIOS
Route::get('/servicios', [ServicioController::class, 'index']);
Route::post('/servicios', [ServicioController::class, 'store']);
Route::get('/servicios/{servicio}', [ServicioController::class, 'show']);
Route::put('/servicios/{servicio}', [ServicioController::class, 'update']);
Route::delete('/servicios/{servicio}', [ServicioController::class, 'destroy']);

// Rutas de resumen
Route::get('/resumen-clientes', [ClienteController::class, 'resumen']);
Route::get('/resumen-servicios', [ServicioController::class, 'resumen']);