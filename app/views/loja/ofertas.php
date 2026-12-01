<section class="wrap secao">
    <p class="kicker">RedGamez</p>
    <h1>Ofertas</h1>
    <nav class="atalhos" aria-label="Nesta página"><a href="#campanhas">Campanhas ativas <b><?= count($campanhas) ?></b></a><a href="#lucky-box">Lucky Box</a></nav>
    <div class="campanhas" id="campanhas"><?php foreach ($campanhas as $c): ?>
        <article class="campanha">
            <div class="campanha-arte" aria-hidden="true">
                <?php foreach ($c['jogos'] as $item): ?>
                <img src="<?= e(cenaGame($item)) ?>" alt="">
                <?php endforeach; ?>
            </div>
            <div class="campanha-dados">
                <p class="kicker"><?= e($c['tipo']) ?></p>
                <h2><?= e($c['texto']) ?></h2>
                <p><?= e($c['detalhe']) ?></p>
                <div class="acoes"><?php foreach ($c['jogos'] as $g): ?>
                    <a class="secundario" href="<?= url('jogo/'.$g['id']) ?>"><?= e($g['titulo']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <section class="painel sorteio" id="lucky-box">
        <div class="roleta" <?= $giro?'data-resultado="'.(int)$giro['percentual'].'"':'' ?>>
            <div class="disco"><span>5%</span><span>10%</span><span>15%</span><span>20%</span></div><i></i>
        </div>
        <div>
            <p class="kicker">Cupom semanal</p>
            <h2>Lucky Box</h2>
            <p>Gire uma vez por semana para ganhar 5%, 10%, 15% ou 20%. A semana começa na segunda-feira, no
                horário de Brasília. O cupom vale até domingo e é aplicado depois das promoções.</p>
            <?php if ($giro): ?><p class="grande"><?= (int)$giro['percentual'] ?>% de desconto</p>
            <p><?= $giro['usado_em']?'Cupom utilizado nesta semana.':'Cupom salvo na sua conta.' ?></p><a
                class="secundario" href="<?= url('carrinho') ?>">Ver carrinho</a>
            <?php elseif (Auth::cliente()): ?>
            <form method="post" data-giro action="<?= url('lucky-box') ?>"><?= Csrf::campo() ?>
                <button class="botao">Girar Lucky Box</button>
            </form>
            <?php else: ?>
            <a class="botao" href="<?= url('login') ?>">Entrar para girar</a>
            <?php endif; ?>
        </div>
    </section>
</section>
