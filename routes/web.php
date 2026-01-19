<?php

use App\Http\Controllers\LibroController;
use App\Http\Controllers\MateriaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('libros', LibroController::class);
Route::resource('materia', MateriaController::class);
