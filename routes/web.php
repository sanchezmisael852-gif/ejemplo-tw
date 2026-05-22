<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí es donde se registran las rutas web para la aplicación. Estas
| rutas son cargadas por el RouteServiceProvider dentro de un grupo que
| contiene el grupo de middleware "web".
|
*/

// Rutas accesibles únicamente para usuarios que NO han iniciado sesión (Guest)
Route::middleware('guest')->group(function () {
    // 1. Mostrar formulario de Login
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    
    // 2. Procesar Login
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    
    // 3. Mostrar formulario de Registro
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    
    // 4. Procesar Registro
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Rutas protegidas únicamente para usuarios AUTENTICADOS (Auth)
Route::middleware('auth')->group(function () {
    // 5. Página de inicio privada
    Route::get('/inicio', [AuthController::class, 'showInicio'])->name('bienvenida');
    
    // 6. Procesar cierre de sesión (Logout seguro con POST)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Mantener otras rutas existentes del proyecto
Route::get('/yair', function () {
    return view('yair');
});