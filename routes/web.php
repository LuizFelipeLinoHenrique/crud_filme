<?php

use App\Http\Controllers\FilmeoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/filmes');
});

Route::get('/filmes', [FilmeoController::class, "index"]);
Route::get('/filmes/create', [FilmeoController::class, "create"]);
Route::get('/filmes/buscar', [FilmeoController::class, "buscar"]);
Route::get('/filmes/{id}/edit', [FilmeoController::class, "edit"]);
Route::post('/filmes', [FilmeoController::class, "store"]);
Route::put('/filmes/{id}', [FilmeoController::class, "update"]);
Route::delete('/filmes/{id}', [FilmeoController::class, "deletar"]);