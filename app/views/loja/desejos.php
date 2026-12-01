<section class="wrap secao">
    <p class="kicker">Minha conta</p>
    <div class="estante"><div><h1>Lista de desejos</h1>
        <p><?= count($games) === 1 ? '1 jogo salvo' : count($games).' jogos salvos' ?></p></div>
        <?php if ($games): ?><a class="secundario" href="<?= url() ?>#catalogo">Explorar catálogo</a><?php endif; ?></div>
    <?php if (!$games): ?><p>Sua lista está vazia. Abra um jogo e clique em “Favoritar”.</p><a class="botao"
        href="<?= url() ?>#catalogo">Explorar catálogo</a>
    <?php endif; ?>
    <div class="grade"><?php foreach ($games as $g) require __DIR__.'/_card.php'; ?></div>
</section>
