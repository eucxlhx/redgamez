<?php

abstract class Controller
{
     
    protected function view(string $arquivo, array $dados = [], string $layout = 'loja'): void
    {
        extract($dados);

        ob_start();
        require __DIR__ . '/../views/' . $arquivo . '.php';
        $conteudo = ob_get_clean();

        require __DIR__ . '/../views/layouts/' . $layout . '.php';
    }

    protected function redirecionar(string $rota, array $parametros = []): void
    {
        header('Location: ' . url($rota, $parametros));
        exit;
    }

    protected function flash(string $tipo, string $mensagem): void
    {
        $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $mensagem];
    }

    protected function campo(string $nome, string $padrao = ''): string
    {
        return trim($_POST[$nome] ?? $padrao);
    }
}
