<article class="card-jogo">
    <a href="<?= url('jogo/'.$g['id']) ?>">
        <div class="arte"><?php if ($img=imagemGame($g['imagem'])): ?><img loading="lazy" src="<?= e($img) ?>"
                alt="<?= e($g['titulo']) ?>">
            <?php else: ?><span>Capa indisponível</span><?php endif; ?></div>
        <div class="card-corpo"><small><?= e($g['plataforma']) ?> · <?= e($g['categoria']) ?></small>
            <h3><?= e($g['titulo']) ?></h3>
            <div class="valor">
                <?php $hoje = Ofertas::precoVitrine($g); if ($hoje < $g['preco']): ?><del><?= preco($g['preco']) ?></del>
                <?php endif; ?>
                <?= $hoje > 0 ? preco($hoje) : 'Grátis' ?></div>
            <?php if (!$g['estoque']): ?><small>Esgotado</small><?php endif; ?>
        </div>
    </a>
    <?php if (isset($g['preco_inicial'])): ?>
    <div class="card-extra"><?php if ($hoje < $g['preco_inicial']): ?><p>Quando você favoritou:
            <?= preco($g['preco_inicial']) ?>. Hoje: <?= preco($hoje) ?>.</p><?php endif; ?>
        <form method="post" action="<?= url('favorito/'.$g['id']) ?>"><?= Csrf::campo() ?>
            <button class="link">Remover da lista</button>
        </form>
    </div>
    <?php endif; ?>
</article>
