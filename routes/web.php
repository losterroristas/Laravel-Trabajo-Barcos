<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\BarcoController;

Route::get('/', function () {
    return redirect()->route('barcos.index');
});

// Rutas de login/register/logout (SOLO UNA VEZ)
Auth::routes();

Route::middleware('auth')->group(function () {
    Route::resource('categorias', CategoriaController::class)->except(['show']);
    Route::resource('barcos', BarcoController::class);

});

// Home
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
