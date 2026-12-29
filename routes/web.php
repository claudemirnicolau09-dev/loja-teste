<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OlaController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LojaController;

// Vitrine pública da TEAcolhe
Route::get('/', [LojaController::class, 'index'])->name('loja');
Route::get('/produto/{produto}', [LojaController::class, 'show'])->name('loja.produto');
Route::get('/categoria/{categoria}', [LojaController::class, 'categoria'])->name('loja.categoria');

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/ola/{nome}', [OlaController::class, 'ola']);

    Route::get('/produtos', [ProdutoController::class, 'index']);
    Route::post('/produtos', [ProdutoController::class, 'store']);
    Route::put('/produtos/{id}', [ProdutoController::class, 'update']);
    Route::delete('/produtos/{id}', [ProdutoController::class, 'destroy']);

    Route::get('/categorias', [CategoriaController::class, 'index']);
    Route::post('/categorias', [CategoriaController::class, 'store']);
    Route::put('/categorias/{id}', [CategoriaController::class, 'update']);
    Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy']);
});
