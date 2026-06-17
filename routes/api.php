<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\ServicioController;

Route::get('/clientes', [ClienteController::class, 'index']);
Route::post('/clientes', [ClienteController::class, 'store']);

Route::get('/servicios', [ServicioController::class, 'index']);
Route::post('/servicios', [ServicioController::class, 'store']);

// Rutas pedidas para el examen:
// Dos rutas en diferentes controladores que rescatan datos de la base de datos.
Route::get('/resumen-clientes', [ClienteController::class, 'resumen']);
Route::get('/resumen-servicios', [ServicioController::class, 'resumen']);