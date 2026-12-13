<?php

use App\Http\Controllers\FilmeController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\RealizadorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InicioController::class, 'index'])->name('inicio');

Route::get('/filmes', [FilmeController::class, 'index'])->name('filmes.index');

Route::get('/filmes/{filme}', [FilmeController::class, 'show'])
    ->whereNumber('filme')
    ->name('filmes.show');

Route::get('/realizadores', [RealizadorController::class, 'index'])->name('realizadores.index');

Route::get('/realizadores/{realizador:slug}', [RealizadorController::class, 'show'])
    ->name('realizadores.show');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
