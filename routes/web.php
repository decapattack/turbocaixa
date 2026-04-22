<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConfiguracaoController;
use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Configurações
    Route::get('/configuracoes', [ConfiguracaoController::class, 'index'])->name('configuracoes.index');
    Route::post('/configuracoes', [ConfiguracaoController::class, 'atualizar'])->name('configuracoes.atualizar');

    // Clientes
    Route::get('/clientes/exportar', [\App\Http\Controllers\ClienteController::class, 'exportar'])->name('clientes.exportar')->middleware('can:ver_cliente');
    Route::post('/clientes/importar', [\App\Http\Controllers\ClienteController::class, 'importar'])->name('clientes.importar')->middleware('can:criar_cliente');
    Route::resource('clientes', \App\Http\Controllers\ClienteController::class);

    // Categorias
    Route::resource('categorias', \App\Http\Controllers\CategoriaController::class);

    // Produtos
    Route::post('/produtos/{produto}/movimentar', [\App\Http\Controllers\ProdutoController::class, 'movimentarEstoque'])->name('produtos.movimentar');
    Route::resource('produtos', \App\Http\Controllers\ProdutoController::class);

    // Pedidos
    Route::patch('/pedidos/{pedido}/status', [\App\Http\Controllers\PedidoController::class, 'alterarStatus'])->name('pedidos.status');
    Route::resource('pedidos', \App\Http\Controllers\PedidoController::class);

    // Relatórios
    Route::prefix('relatorios')->name('relatorios.')->group(function () {
        Route::get('/', [\App\Http\Controllers\RelatorioController::class, 'index'])->name('index');
        Route::get('/vendas', [\App\Http\Controllers\RelatorioController::class, 'vendas'])->name('vendas');
        Route::get('/produtos-mais-vendidos', [\App\Http\Controllers\RelatorioController::class, 'produtosMaisVendidos'])->name('produtos_mais_vendidos');
        Route::get('/clientes-mais-compras', [\App\Http\Controllers\RelatorioController::class, 'clientesMaisCompras'])->name('clientes_mais_compras');
        Route::get('/estoque', [\App\Http\Controllers\RelatorioController::class, 'estoque'])->name('estoque');
        Route::get('/movimentacao-estoque', [\App\Http\Controllers\RelatorioController::class, 'movimentacaoEstoque'])->name('movimentacao_estoque');
        Route::get('/pedidos-por-status', [\App\Http\Controllers\RelatorioController::class, 'pedidosPorStatus'])->name('pedidos_por_status');
    });
});

require __DIR__.'/auth.php';
