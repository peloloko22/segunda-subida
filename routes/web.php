<?php

use App\Http\Controllers\PersonaController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\TareaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\AuthController;
Route::get('/register', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

route::resource('personas', PersonaController::class);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

route::resource('proyectos', ProyectoController::class);
// route::resource('tareas', TareaController::class);
Route::get('/tareas/{proyecto}', [TareaController::class, 'index']);
Route::post('/tareas', [TareaController::class, 'store']);
Route::delete('/tareas/{id}', [TareaController::class, 'destroy']);
Route::put('/tareas/{id}', [TareaController::class, 'update']);