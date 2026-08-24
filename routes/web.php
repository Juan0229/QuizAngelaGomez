<?php

use App\Http\Controllers\EditorialController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CopyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ConsultasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('editoriales', EditorialController::class);
Route::resource('authors', AuthorController::class);
Route::resource('books', BookController::class);
Route::resource('copies', CopyController::class);
Route::resource('users', UserController::class);

Route::get('/consultas/usuarios', [ConsultasController::class, 'usuariosConCopias']);
Route::get('/consultas/autores', [ConsultasController::class, 'autoresConLibros']);
Route::get('/consultas/editoriales', [ConsultasController::class, 'editorialesConLibros']);
