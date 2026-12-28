<?php

use Illuminate\Support\Facades\Route;

// ==========================================
// 🌐 RUTAS DEL DASHBOARD (subdominio o /dashboard en local)
// ==========================================
Route::domain('dashboard.comunidadecowaste.com')->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    });
    Route::view('/{any}', 'dashboard')->where('any', '.*');
});

// Ruta alternativa para desarrollo local (sin subdominio)
Route::prefix('dashboard')->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    });
    Route::view('/{any}', 'dashboard')->where('any', '.*');
});

// ==========================================
// 🛒 RUTAS DE LA TIENDA (dominio principal)
// ==========================================
Route::get('/', function () {
    return view('welcome');
});
Route::view('/{any}', 'welcome')->where('any', '.*');

require __DIR__.'/auth.php';