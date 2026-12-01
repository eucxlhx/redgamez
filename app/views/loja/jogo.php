<section class="wrap secao"><a class="voltar" href="<?= url() ?>#catalogo">← Catálogo</a>
    <div class="produto ficha-destaque">
        <?php if ($cena = cenaGame($game)): ?><img class="ficha-arte" src="<?= e($cena) ?>" alt=""><?php endif; ?>
        <div class="capa-prod"><?php if ($img=imagemGame($game['imagem'])): ?><img src="<?= e($img) ?>"
                alt="<?= e($game['titulo']) ?>"><?php else: ?>Capa indisponível<?php endif; ?></div>
        <div>
            <p class="ficha-tags"><span><?= e($game['categoria']) ?></span><span><?= e($game['plataforma']) ?></span></p>
            <h1><?= e($game['titulo']) ?></h1>
            <p class="intro"><?= e($game['descricao']) ?></p>
            <p><?= e($game['etiquetas']) ?></p>
            <dl>
                <dt>Classificação brasileira</dt>
                <dd><?= e($game['idade']) ?><?= is_numeric($game['idade'])?' anos':'' ?></dd>
                <dt>Idiomas</dt>
                <dd><?= e($game['idiomas']) ?></dd>
                <dt>Disponibilidade</dt>
                <dd><?= textoEstoque($game['estoque']) ?></dd>
            </dl>
            <?php $preco=Ofertas::precoVitrine($game); ?><p class="grande">
                <?php if ($preco<$game['preco']): ?><del><?= preco($game['preco']) ?></del>
                <?php endif; ?><?= $preco?preco($preco):'Grátis' ?></p>
            <div class="acoes">
                <form method="post" action="<?= url('carrinho/adicionar') ?>"><?= Csrf::campo() ?><input
                        type="hidden" name="game_id" value="<?= $game['id'] ?>"><button class="botao"
                        <?= $game['estoque']?'':'disabled' ?>><?= $game['estoque']?'Adicionar ao carrinho':'Esgotado' ?></button>
                </form>
                <form method="post" action="<?= url('favorito/'.$game['id']) ?>"><?= Csrf::campo() ?><input
                        type="hidden" name="voltar" value="jogo"><input type="hidden" name="acao"
                        value="<?= $salvo?'remover':'salvar' ?>"><button
                        class="secundario"><?= $salvo?'Desfavoritar':'Favoritar' ?></button></form>
            </div>
        </div>
    </div>
    <nav class="atalhos" aria-label="Nesta ficha">
        <a href="#videos">Vídeos</a><a href="#conversa">Comunidade <b><?= count($comentarios) ?></b></a>
        <a href="#avaliacoes">Avaliações <b><?= count($avaliacoes) ?></b></a>
    </nav>
    <div class="duas" id="videos">
        <section class="painel">
            <p class="kicker">Vídeo do jogo</p>
            <h2>Trailer</h2><?php if ($game['trailer']): ?>
            <a class="secundario" target="_blank" rel="noopener" href="<?= e($game['trailer']) ?>">Assistir ao
                trailer</a>
            <?php else: ?><p>Vídeo ainda não cadastrado.</p><?php endif; ?>
        </section>
        <section class="painel">
            <p class="kicker">Gameplay</p>
            <h2>Quem já jogou</h2>
            <div class="acoes">
                <?php if ($game['gameplay']): ?>
                    <a class="secundario" target="_blank" rel="noopener" href="<?= e($game['gameplay']) ?>"><?= e($game['criador']) ?></a>
                <?php endif; ?>
                <?php if ($outroGameplay): ?>
                    <a class="secundario" target="_blank" rel="noopener" href="<?= e($outroGameplay['url']) ?>"><?= e($outroGameplay['canal']) ?></a>
                <?php endif; ?>
                <?php if (!$game['gameplay'] && !$outroGameplay): ?><p>Gameplay ainda não cadastrado.</p><?php endif; ?>
            </div>
        </section>
    </div>
    <?php require __DIR__ . '/_conversa.php'; ?>
    <section class="painel" id="avaliacoes">
        <p class="kicker">Histórico de compras</p>
        <h2>Avaliações</h2><?php foreach ($avaliacoes as $av): ?>
        <article class="opiniao"><b><?= e($av['nome']) ?> · <?= $av['nota'] ?>/5</b> <small>Compra
                verificada<?= $av['demonstracao']?' · Dados de teste':'' ?></small>
            <p><?= e($av['comentario']) ?></p>
        </article>
        <?php endforeach; ?>
        <?php if (!$avaliacoes): ?><p>Ainda não há avaliações para este jogo.</p><?php endif; ?>
        <?php if ($podeAvaliar): ?>
        <form class="form-av" method="post" action="<?= url('avaliar/'.$game['id']) ?>"><?= Csrf::campo() ?>
            <label>Sua nota<select name="nota"><?php foreach ([5,4,3,2,1] as $n): ?>
                    <option><?= $n ?></option>
                    <?php endforeach; ?>
                </select></label><label>Seu comentário<textarea required maxlength="700"
                    name="comentario"></textarea></label><button class="secundario">Salvar avaliação</button>
        </form>
        <?php else: ?><small>Clientes com pedido pago, enviado ou entregue podem avaliar.</small><?php endif; ?>
    </section>
</section>
