<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VendedorController;
use App\Http\Controllers\VisitasController;
use App\Http\Controllers\HistorialController;

// ================== LOGIN ==================
Route::get('/', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

// ================== SISTEMA WEB ==================
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/vendedores', [VendedorController::class, 'index']);
Route::get('/visitas', [VisitasController::class, 'index']);
Route::get('/historial', [HistorialController::class, 'index']);
