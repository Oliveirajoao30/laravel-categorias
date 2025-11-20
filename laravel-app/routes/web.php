<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;

Route::get('/', function () {
    return view('welcome');
});

// Rotas de Categorias (CRUD completo)
Route::resource('categorias', CategoriaController::class);