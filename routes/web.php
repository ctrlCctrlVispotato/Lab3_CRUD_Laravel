<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia; 

// Importa el controlador de productos
use App\Http\Controllers\ProductController;

// 1. Redirecciona la raíz a la lista de productos
Route::get('/', function () {
    return redirect()->route('products.index'); // Mejor usar route() para evitar hardcodeo de URLs
})->name('home'); // Dale un nombre si quieres referenciarla

// 2. Rutas CRUD para productos
Route::resource('products', ProductController::class);

// 3. Rutas para Inertia
Route::get('/welcome-inertia', function () { 
    return Inertia::render('Welcome');
})->name('welcome.inertia');

Route::get('/dashboard', function () { 
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 4. Archivos de rutas adicionales
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';