<?php
$idades = ['Livre'=>'Livre', '6'=>'6 anos', '10'=>'10 anos', '12'=>'12 anos', '14'=>'14 anos',
          '16'=>'16 anos', '18'=>'18 anos', 'Não informada'=>'Não informada'];
$idiomas = ['Português','Inglês','Espanhol','Francês'];
$opcoes = [
    'plataforma' => ['Plataforma', array_combine(Game::PLATAFORMAS, Game::PLATAFORMAS)],
    'categoria' => ['Gênero', array_column($categorias,'nome','id')],
    'idade' => ['Classificação', $idades],
    'idioma' => ['Idioma', array_combine($idiomas,$idiomas)],
];
$avancados = array_intersect_key($filtros, array_flip(['categoria','plataforma','idade','idioma','min','max']));
?>
<?php if ($home): ?>
<section class="hero">
    <div class="wrap hero-dentro">
        <div>
            <p class="kicker">Descoberta de jogos</p>
            <h1>Encontre seu<br><em>próximo jogo</em></h1>
            <p class="hero-texto">Quatro escolhas para encontrar os jogos<br class="desktop"> que têm a sua cara.
            </p>
            <div class="acoes"><a class="botao" href="<?= url('quiz') ?>">Fazer o quiz <span aria-hidden="true"
                        class="seta-link"></span></a><a class="transparente" href="#catalogo">Explorar catálogo</a>
            </div>
        </div>
    </div>
</section>
<?php if ($campanhas): ?><aside class="faixa">
    <div class="wrap faixa-dentro" data-faixa>
        <?php foreach ($campanhas as $i=>$c): ?>
        <div class="slide" <?= $i ? 'hidden':'' ?>><b><?= e($c['tipo']) ?></b><a
                href="<?= url('ofertas') ?>"><?= e($c['texto']) ?></a></div>
        <?php endforeach; ?>
        <div class="controles"><button type="button" data-anterior aria-label="Oferta anterior">‹</button><button
                type="button" data-pausa aria-label="Pausar rotação">❚❚</button><button type="button" data-proxima
                aria-label="Próxima oferta">›</button></div>
    </div>
</aside><?php endif; endif; ?>
<section id="catalogo" class="wrap secao">
    <div class="cabecalho">
        <div>
            <p class="kicker">Vitrine</p>
            <h2>Catálogo de jogos</h2>
        </div><span class="muted"><?= $total ?> jogos</span>
    </div>
    <form class="filtros" method="get" action="<?= url() ?>#catalogo">
        <label class="busca">Buscar jogo<input type="search" name="buscar" value="<?= e($filtros['buscar']) ?>"
                placeholder="Nome do jogo"></label>
        <label>Ordenar por<select
                name="ordem"><?php foreach ([''=>'Nome','menor'=>'Menor preço','maior'=>'Maior preço','vendas'=>'Mais vendidos'] as $v=>$n): ?>
                <option value="<?= $v ?>" <?= $filtros['ordem']===$v?'selected':'' ?>><?= $n ?></option>
                <?php endforeach; ?>
            </select></label>
        <button class="botao">Buscar</button>
        <details class="mais-filtros" <?= array_filter($avancados,'strlen')?'open':'' ?>>
            <summary>Filtrar catálogo</summary>
            <div class="avancados"><?php foreach ($opcoes as $chave=>[$rotulo,$valores]): ?>
                <label><?= $rotulo ?><select name="<?= $chave ?>">
                        <option value="">Todos</option>
                        <?php foreach ($valores as $v=>$n): ?>
                        <option value="<?= e($v) ?>" <?= (string)$v===$filtros[$chave]?'selected':'' ?>>
                            <?= e($n) ?></option>
                        <?php endforeach; ?>
                    </select></label>
                <?php endforeach; ?>
                <label>De (R$)<input type="number" min="0" step=".01" name="min" placeholder="0"
                        value="<?= e($filtros['min']) ?>"></label>
                <label>Até (R$)<input type="number" min="0" step=".01" name="max" placeholder="Sem limite"
                        value="<?= e($filtros['max']) ?>"></label>
                <button class="secundario">Aplicar filtros</button><a class="link"
                    href="<?= url() ?>#catalogo">Limpar filtros</a>
            </div>
        </details>
    </form>
    <?php if (!$games): ?><p class="painel">Nenhum jogo encontrado. Tente ampliar os filtros.</p><?php endif; ?>
    <div class="grade"><?php foreach ($games as $g) require __DIR__.'/_card.php'; ?></div>
    <?php if ($paginas>1): ?><nav class="paginacao" aria-label="Páginas do catálogo">
        <?php for($p=1;$p<=$paginas;$p++): ?>
        <a <?= $p===$pagina?'aria-current="page"':'' ?>
            href="<?= e(url('',array_filter($filtros,'strlen')+['pagina'=>$p])) ?>#catalogo"><?= $p ?></a>
        <?php endfor; ?>
    </nav><?php endif; ?>
</section>
