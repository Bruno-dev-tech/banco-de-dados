<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ControllerProduto;
use App\Models\Produto;

Route::get('/', function () {
    return view('welcome');
});

// Rota para ABRIR a tela do formulário (GET)
Route::get('/produtos/criar', [ControllerProduto::class, 'create']);

// Rota para ENVIAR os dados do formulário (POST)
Route::post('/produtos', [ControllerProduto::class, 'store'])->name('produtos.store');
