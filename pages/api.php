<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FiltroAnoController;
Route::get('/filtro-ano/{ano}', [FiltroAnoController::class, 'listar']);
Route::post('/filtro-ano/gerar/{ano}', [FiltroAnoController::class, 'gerarAno']);

use App\Http\Controllers\AuthController;
Route::post('/login', [AuthController::class, 'login']);
Route::post('/verificar-senha', [AuthController::class, 'verificarSenha']);

use App\Http\Controllers\UserController;
Route::post('/users', [UserController::class, 'store']);
Route::post('/usuario/foto', [UserController::class, 'uploadFoto']);
Route::get('/usuario/perfil/{user_id}', [UserController::class, 'perfil']);

use App\Http\Controllers\EstoqueController;
Route::get('/estoque', [EstoqueController::class, 'index']);
Route::post('/estoque', [EstoqueController::class, 'store']);
Route::put('/estoque/{id}', [EstoqueController::class, 'update']);
Route::delete('/estoque/{id}', [EstoqueController::class, 'destroy']);


use App\Http\Controllers\ProdutoController;
Route::get('/produtos/buscar', [ProdutoController::class, 'buscar']);
Route::get('/produtos', [ProdutoController::class, 'index']);
Route::get('/produtos/{id}', [ProdutoController::class, 'show']);
Route::post('/produtos', [ProdutoController::class, 'store']);
Route::put('/produtos/{id}', [ProdutoController::class, 'update']);
Route::delete('/produtos/{id}', [ProdutoController::class, 'destroy']);

use App\Http\Controllers\VendaController;
Route::get('/vendas', [VendaController::class, 'index']);
Route::post('/vendas', [VendaController::class, 'store']);
Route::put('/vendas/{id}', [VendaController::class, 'update']);
Route::delete('/vendas/{id}', [VendaController::class, 'destroy']);
Route::post('/vendas/recalcular', function () {
    $vendas = \App\Models\Venda::all();

    foreach ($vendas as $v) {
        $v->valor_total = $v->quantidade * $v->valor_unit;
        $v->save();
    }

    return response()->json(['status' => 'ok']);
});


use App\Http\Controllers\MensagemController;
Route::post('/mensagens', [MensagemController::class, 'store']);
Route::get('/mensagens', [MensagemController::class, 'index']);

use App\Http\Controllers\CarrinhoController;
Route::get('/carrinho/{usuario_id}', [CarrinhoController::class, 'index']);
Route::post('/carrinho/adicionar', [CarrinhoController::class, 'adicionar']);
Route::post('/carrinho/remover', [CarrinhoController::class, 'remover']);
Route::post('/carrinho/atualizar-quantidade', [CarrinhoController::class, 'atualizarQuantidade']);

use App\Http\Controllers\PedidoController;
Route::get('/pedidos', [PedidoController::class, 'index']);
Route::post('/pedidos/finalizar', [PedidoController::class, 'finalizarCompra']);
Route::put('/pedidos/{id}/status', [PedidoController::class, 'atualizarStatus']);
Route::get('/meus-pedidos/{usuarioId}', [PedidoController::class, 'meusPedidos']);

use App\Http\Controllers\RegistrarVendaController;

Route::post('/registrar-venda/{pedido}', [RegistrarVendaController::class, 'registrar']);
