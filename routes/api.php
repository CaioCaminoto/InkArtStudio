<?php

use App\Http\Controllers\Api\AgendamentoController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\ItemController;
use Illuminate\Support\Facades\Route;

// todas as rotas daqui ganham o prefixo /api

// rota aberta: gera o Bearer Token (Sanctum)
Route::post('/login', [AuthController::class, 'login'])->name('api.login');

// rotas protegidas: sem o token no header Authorization volta 401
Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::apiResource('clientes', ClienteController::class)->only(['index', 'store', 'show']);
    Route::apiResource('itens', ItemController::class)->only(['index', 'show'])->parameters(['itens' => 'item']);
    Route::apiResource('agendamentos', AgendamentoController::class)->only(['index', 'store', 'show']);
    Route::patch('/agendamentos/{agendamento}/status', [AgendamentoController::class, 'atualizarStatus'])
        ->name('agendamentos.status');
});
