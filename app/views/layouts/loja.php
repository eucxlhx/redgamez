<?php
$cliente = Auth::cliente();
$rota = $_GET['url'] ?? '';
$aba = str_starts_with($rota, 'quiz') ? 'comunidade' : (str_starts_with($rota,'jogo/') ? '' : $rota);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | RedGamez</title>
    <link rel="icon" href="<?= asset('marca/favicon.ico') ?>">
    <link rel="stylesheet" href="<?= asset('css/loja.css') ?>">
    <script defer src="<?= asset('js/loja.js') ?>"></script>
</head>
<body>
    <a class="pular" href="#principal">Pular para o conteúdo</a>
    <header class="cab">
        <div class="cab-dentro">
            <a href="<?= url() ?>" class="marca" aria-label="RedGamez, início"><img
                    src="<?= asset('marca/dragao.svg') ?>" alt="">Red<span>Gamez</span></a>
            <nav aria-label="Principal">
                <?php foreach ([''=>'Loja','ofertas'=>'Ofertas','desejos'=>'Lista de desejos','comunidade'=>'Comunidade'] as $destino=>$nome): ?>
                <a href="<?= url($destino) ?>"
                    <?= $aba === $destino ? 'aria-current="page"' : '' ?>><?= $nome ?></a>
                <?php endforeach; ?>
            </nav>
            <div class="conta"><a href="<?= url('carrinho') ?>" class="sacola"
                    aria-label="Carrinho, <?= qtdCarrinho() ?> itens"><svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path d="M4 8h16l-1 12H5L4 8Z M8 9V6a4 4 0 018 0v3" />
                    </svg><b><?= qtdCarrinho() ?></b></a>
                <?php if ($cliente): ?><details>
                    <summary><?= e(explode(' ',$cliente['nome'])[0]) ?></summary>
                    <div class="conta-menu"><a href="<?= url('admin/login') ?>">Painel da equipe</a><a href="<?= url('meus-pedidos') ?>">Meus pedidos</a><a
                            href="<?= url('sair') ?>">Sair</a></div>
                </details>
                <?php else: ?>
                <a class="login-btn" href="<?= url('login') ?>">Entrar</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <main id="principal">
        <div class="wrap"><?php mostrarFlash(); ?></div><?= $conteudo ?>
    </main>
    <footer>© 2026 RedGamez | Loja de Jogos
    </footer>
</body>
</html>
