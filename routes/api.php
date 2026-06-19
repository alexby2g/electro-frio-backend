<?php

use App\Http\Controllers\Api\CitaController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DetalleTecnicoController;
use App\Http\Controllers\Api\EquipoController;
use App\Http\Controllers\Api\PagoController;
use App\Http\Controllers\Api\ServicioController;
use App\Http\Controllers\Api\TecnicoController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::apiResource('clientes', ClienteController::class);
Route::apiResource('tecnicos', TecnicoController::class);
Route::apiResource('servicios', ServicioController::class);
Route::apiResource('equipos', EquipoController::class);
Route::apiResource('citas', CitaController::class);
Route::put('/citas/{cita}/finalizar', [CitaController::class, 'finalizar']);
Route::apiResource('pagos', PagoController::class);
Route::apiResource('detalle-tecnicos', DetalleTecnicoController::class)->parameters([
    'detalle-tecnicos' => 'detalleTecnico',
]);

Route::get('/resumen-clientes', [ClienteController::class, 'resumen']);
Route::get('/resumen-servicios', [ServicioController::class, 'resumen']);
