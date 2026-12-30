<?php

use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Welcome'));

// Sessão 3: tudo aqui só abre logado (Breeze cuida do login)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('produtos', ProdutoController::class)->except(['show']);
});

require __DIR__.'/auth.php';
