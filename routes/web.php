<?php

use App\Http\Controllers\MainController;

use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::view('/login', 'auth.login')->name('login');
});
Route::get('/', [MainController::class, 'index'])->middleware('auth')->name('home');


// Carros
Route::get('/carros', [App\Http\Controllers\CarroController::class, 'index'])->name('carros.index');
Route::get('/carros/carro/{id}', [App\Http\Controllers\CarroController::class, 'carro'])->name('carros.carro');
Route::get('/carros/create', [App\Http\Controllers\CarroController::class, 'create'])->name('carros.create');
Route::post('/carros', [App\Http\Controllers\CarroController::class, 'store'])->name('carros.store');
Route::get('/carros/edit/{id}', [App\Http\Controllers\CarroController::class, 'edit'])->name('carros.edit');
Route::put('/carros/{id}', [App\Http\Controllers\CarroController::class, 'update'])->name('carros.update');
Route::delete('/carros/{id}', [App\Http\Controllers\CarroController::class, 'destroy'])->name('carros.destroy');
Route::get('carro/destroy/{id}', [App\Models\Carro::class, 'destroy'])->name('carros.destroy');
Route::get('/carros/trabalhos', [App\Http\Controllers\CarroController::class, 'index_trabalho'])->name('carros.trabalho');
Route::get('/carros/trabalho', [App\Http\Controllers\CarroController::class, 'addServico'])->name('carros.trabalho.carro');
Route::post('/carros/trabalho', [App\Http\Controllers\CarroController::class, 'storeServico'])->name('carros.servico.store');
Route::post('/ordens-servico/{id}/iniciar', [App\Http\Controllers\CarroController::class, 'iniciarServico'])->name('carros.servico.iniciar');
Route::post('/ordens-servico/{id}/finalizar', [App\Http\Controllers\CarroController::class, 'finalizarServico'])->name('carros.servico.finalizar');
Route::get('/carros/finalizado', [App\Http\Controllers\CarroController::class, 'index_finalizado'])->name('carros.finalizado');

// clientes
Route::get('/clientes', [App\Http\Controllers\ClienteController::class, 'index'])->name('clientes.index');
Route::get('/clientes/create', [App\Http\Controllers\ClienteController::class, 'create'])->name('clientes.create');
Route::post('/clientes', [App\Http\Controllers\ClienteController::class, 'store'])->name('clientes.store');
Route::get("/clientes/cliente/{id}", [App\Http\Controllers\ClienteController::class, 'cliente'])->name('cliente.dados');
Route::get('/clientes/clienteEdit/{id}', [App\Http\Controllers\ClienteController::class, 'edit'])->name('clientes.editar');
Route::put('/clientes/{id}', [App\Http\Controllers\ClienteController::class, 'update'])->name('clientes.update');
Route::delete('/clientes/{id}', [App\Http\Controllers\ClienteController::class, 'destroy'])->name('cliente.destroy');
Route::get('/clientes/servicos', [App\Http\Controllers\ClienteController::class, 'indexServicos'])->name('servicos');
Route::get('clientes/servicos/create', [App\Http\Controllers\ClienteController::class, 'servicoCreate'])->name('servicos.create');
Route::post('clientes/servicos', [App\Http\Controllers\ClienteController::class, 'servicoStore'])->name('servicos.store');
Route::get('clientes/servicos/edit/{id}', [App\Http\Controllers\ClienteController::class, 'servicoEdit'])->name('servicos.edit');
Route::post('clientes/servicos/update/{id}', [App\Http\Controllers\ClienteController::class, 'servicoUpdate'])->name('servicos.update');
Route::delete('servico/destroy/{id}', [App\Http\Controllers\ClienteController::class, 'serviceDestroy'])->name('servicoDestroy');

// funcionários
Route::get('/funcionarios', [App\Http\Controllers\FuncionarioController::class, 'index'])->name('funcionarios.index');
