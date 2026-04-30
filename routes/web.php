<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken; // 👈 IMPORTANTE

Route::get('/', function () {
    return view('welcome');
});

/**
 * Rutas de productos (CRUD)
 */
Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);

/**
 * Ruta de ventas (SIN CSRF)
 */
Route::post('/sales', [SaleController::class, 'store'])
    ->withoutMiddleware([VerifyCsrfToken::class]); // ✅ AQUÍ ESTÁ LA SOLUCIÓN