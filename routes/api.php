<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Api\UbicacionController;
use App\Http\Controllers\Api\MensajeController;
use App\Http\Controllers\Api\VendedorController;
use App\Http\Controllers\Api\TokenController;
use App\Http\Controllers\Api\VisitaController;
/*
|--------------------------------------------------------------------------
| API Routes - Geolocalización
|--------------------------------------------------------------------------
*/

// 🔥 TEST API
Route::get('/', function () {
    return response()->json([
        'api' => 'Geoloc Backend',
        'status' => 'ok'
    ]);
});

// ================== UBICACIONES ==================
Route::post('/guardar-ubicacion', [UbicacionController::class, 'guardar']);
Route::get('/ubicaciones', [UbicacionController::class, 'index']);

// ================== VENDEDORES ==================
Route::get('/vendedores', [VendedorController::class, 'index']);

// ================== MENSAJES ==================
Route::get('/mensajes', [MensajeController::class, 'index']);
Route::post('/enviar-mensaje', [MensajeController::class, 'store']);
Route::delete('/mensaje/{id}', [MensajeController::class, 'destroy']);

// ================== TOKENS (NOTIFICACIONES) ==================
Route::post('/guardar-token', [TokenController::class, 'store']);
Route::get('/tokens', [TokenController::class, 'index']);

Route::post('/guardar-visita', [VisitaController::class, 'store']);
Route::get('/visitas', [VisitaController::class, 'index']);

