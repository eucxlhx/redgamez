<?php

$router->get('',                        'LojaController@index');
$router->get('jogo/{id}',               'LojaController@jogo');

$router->get('carrinho',                'CarrinhoController@index');
$router->post('carrinho/adicionar',     'CarrinhoController@adicionar');
$router->post('carrinho/atualizar',     'CarrinhoController@atualizar');
$router->post('carrinho/remover/{id}',  'CarrinhoController@remover');
$router->post('carrinho/finalizar',     'CarrinhoController@finalizar');

$router->get('login',                   'AuthController@loginCliente');
$router->post('login',                  'AuthController@entrarCliente');
$router->get('cadastro',                'AuthController@cadastro');
$router->post('cadastro',               'AuthController@salvarCadastro');
$router->get('sair',                    'AuthController@sairCliente');

$router->get('meus-pedidos',            'ContaController@pedidos');

$router->get('admin/login',             'AuthController@loginEquipe');
$router->post('admin/login',            'AuthController@entrarEquipe');
$router->get('admin/sair',              'AuthController@sairEquipe');

$router->get('admin',                   'DashboardController@index');
$router->get('admin/relatorio',         'RelatorioController@index');

$cruds = [
    'games'      => 'GameController',
    'categorias' => 'CategoriaController',
    'clientes'   => 'ClienteController',
    'usuarios'   => 'UsuarioController',
    'pedidos'    => 'PedidoController',
];

foreach ($cruds as $caminho => $controller) {
    $router->get("admin/$caminho",                  "$controller@index");
    $router->get("admin/$caminho/novo",             "$controller@novo");
    $router->post("admin/$caminho/salvar",          "$controller@salvar");
    $router->get("admin/$caminho/editar/{id}",      "$controller@editar");
    $router->post("admin/$caminho/atualizar/{id}",  "$controller@atualizar");
    $router->post("admin/$caminho/excluir/{id}",    "$controller@excluir");
}

$router->get('admin/pedidos/ver/{id}',  'PedidoController@ver');

$router->get('ofertas', 'LojaController@ofertas');
$router->post('lucky-box', 'LojaController@girar');
$router->post('carrinho/cupom', 'CarrinhoController@cupom');
$router->get('desejos', 'LojaController@desejos');
$router->post('favorito/{id}', 'LojaController@favorito');
$router->post('comentar/{id}', 'LojaController@comentar');
$router->post('avaliar/{id}', 'LojaController@avaliar');
$router->get('comunidade', 'ComunidadeController@index');
$router->get('quiz', 'ComunidadeController@quiz');
$router->get('quiz/cyberpunk', 'ComunidadeController@cyberpunk');
$router->get('quiz/lucia', 'ComunidadeController@lucia');
