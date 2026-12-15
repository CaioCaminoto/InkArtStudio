<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PainelController;
use Illuminate\Support\Facades\Route;

// login: so quem NAO esta logado (middleware guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

// area da recepcao: tudo protegido pelo middleware auth
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/painel');
    Route::get('/painel', [PainelController::class, 'index'])->name('painel');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    // pilar 1 e 2: resource controllers (7 rotas cada)
    Route::resource('clientes', ClienteController::class);
    Route::resource('catalogo', ItemController::class)->parameters(['catalogo' => 'item']);

    // pilar 3: agendamento nao e apagado, e cancelado (fica no historico)
    Route::resource('agendamentos', AgendamentoController::class)->except('destroy');
    Route::patch('/agendamentos/{agendamento}/cancelar', [AgendamentoController::class, 'cancelar'])
        ->name('agendamentos.cancelar');
});
