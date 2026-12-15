<?php

use App\Http\Controllers\EstudioController;
use App\Http\Controllers\JogoController;
use Illuminate\Support\Facades\Route;

// A página inicial abre a lista de jogos.
Route::redirect('/', '/jogos')->name('home');

// Rotas dos Jogos

Route::get('/jogos', [JogoController::class, 'index'])->name('jogos.index');
Route::get('/jogos/{jogo}', [JogoController::class, 'show'])->name('jogos.show');

// Rotas dos Estudios

Route::get('/estudios', [EstudioController::class, 'index'])->name('estudios.index');
Route::get('estudios/{estudio}', [EstudioController::class, 'show'])->name('estudios.show');

// Mostra um erro quando o caminho não existe.
Route::fallback(function () {
    abort(404);
})->name('fallback');
