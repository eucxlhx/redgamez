<section class="wrap secao estreita"><a class="voltar" href="<?= url('comunidade') ?>">← Comunidade</a>
    <header class="fan-capa <?= $chave === 'cyberpunk' ? 'night-city' : 'los-santos' ?>"><p class="kicker">Quiz de fã</p>
    <h1><?= e($titulo) ?></h1></header>
    <?php if ($resultado): ?>
    <article class="painel">
        <p class="kicker">Seu resultado</p>
        <h2><?= e($resultado[0]) ?></h2>
        <p class="intro"><?= e($resultado[1]) ?></p><a class="botao" href="<?= url('quiz/'.$chave) ?>">Jogar
            novamente</a>
    </article>
    <?php else: ?>
    <form method="get" action="<?= url() ?>"><input type="hidden" name="url" value="quiz/<?= $chave ?>">
        <?php foreach ($perguntas as $i=>[$pergunta,$opcoes]): ?><fieldset class="painel">
            <legend><?= e($pergunta) ?></legend><?php foreach ($opcoes as $v=>$n): ?>
            <label class="alternativa"><input type="radio" required name="r[<?= $i ?>]" value="<?= e($v) ?>">
                <?= e($n) ?></label>
            <?php endforeach; ?>
        </fieldset><?php endforeach; ?>
        <button class="botao">Ver meu resultado</button>
    </form>
    <?php endif; ?>
</section>
