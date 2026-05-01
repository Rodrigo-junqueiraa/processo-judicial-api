<?php

use App\Http\Controllers\Api\ProcessoController;
use App\Http\Controllers\Api\AndamentoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Todas as rotas aqui já têm o prefixo /api automaticamente.
| CSRF está desabilitado para rotas API por padrão no Laravel.
*/

// Processos: CRUD completo
Route::apiResource('processos', ProcessoController::class);

// Andamentos: aninhados ao processo
Route::prefix('processos/{processoId}/andamentos')->group(function () {
    Route::get('/',                    [AndamentoController::class, 'index']);
    Route::post('/',                   [AndamentoController::class, 'store']);
    Route::put('/{andamentoId}',       [AndamentoController::class, 'update']);
    Route::delete('/{andamentoId}',    [AndamentoController::class, 'destroy']);
});
