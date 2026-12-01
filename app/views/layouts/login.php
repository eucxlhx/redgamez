<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? 'Entrar') ?> | RedGamez</title>
    <link rel="stylesheet" href="<?= asset('css/login.css') ?>">
    <link rel="icon" href="<?= asset('marca/favicon.ico') ?>">
</head>
<body>

<nav class="navbar">
    <a href="<?= url() ?>" class="brand">
        <img src="<?= asset('marca/dragao.svg') ?>" width="38" height="38" alt="">
        <div class="brand-name">Red<span>Gamez</span></div>
    </a>
</nav>

<div class="login-bg">
    <?= $conteudo ?>
</div>

<footer>© 2026 RedGamez | Loja de Jogos</footer>

<script src="<?= asset('js/validacao.js') ?>"></script>
<script src="<?= asset('js/loja.js') ?>"></script>
</body>
</html>
