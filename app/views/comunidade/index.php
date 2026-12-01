<section class="wrap secao">
    <p class="kicker">RedGamez</p>
    <h1>Central de Comunidade</h1>
    <nav class="atalhos" aria-label="Na comunidade"><a href="#quizzes">Quizzes</a><a href="#rankings">Rankings</a><a href="#agenda">Lançamentos</a><a href="#premios">The Game Awards</a></nav>
    <div class="com-quiz" id="quizzes">
        <div>
            <p class="kicker">Quiz de descoberta</p>
            <h2>Qual jogo combina com você?</h2><a class="botao" href="<?= url('quiz') ?>">Encontrar meu jogo</a>
        </div>
    </div>
    <div class="duas">
        <article class="painel fan-card night-city">
            <p class="kicker">Quiz de fã · Night City</p>
            <h2>Qual personagem de Cyberpunk 2077 você é?</h2><a class="secundario"
                href="<?= url('quiz/cyberpunk') ?>">Responder</a>
        </article>
        <article class="painel fan-card los-santos">
            <p class="kicker">Quiz de fã · GTA</p>
            <h2>A Lucia te namoraria na vida real?</h2><a class="secundario"
                href="<?= url('quiz/lucia') ?>">Responder</a>
        </article>
    </div>
    <div class="duas" id="rankings">
        <article class="painel">
            <h2>Mais vendidos na RedGamez</h2>
            <small>Pedidos pagos, enviados e entregues · Atualizado em <?= date('d/m/Y H:i') ?> (Brasília)</small>
            <ol class="ranking"><?php foreach ($ranking as $g): ?>
                <li><a href="<?= url('jogo/'.$g['id']) ?>"><?= e($g['titulo']) ?></a><b><?= $g['vendas'] ?> un.</b>
                </li>
                <?php endforeach; ?>
            </ol>
            <?php if (!$ranking): ?><p>Ainda não há vendas confirmadas.</p><?php endif; ?>
        </article>
        <article class="painel">
            <h2>Em alta na Steam</h2><small>Seleção manual · Novembro de 2026 · Atualizada em 30/11/2026</small>
            <p>Três jogos entre os mais jogados por usuários simultâneos no levantamento da Steam.</p>
            <ul>
                <li>Counter-Strike 2</li>
                <li>Dota 2</li>
                <li>PUBG: BATTLEGROUNDS</li>
            </ul>
            <a class="fonte" href="https://store.steampowered.com/charts/mostplayed" target="_blank"
                rel="noopener">Fonte: Steam Charts</a>
        </article>
    </div>
    <section class="painel" id="agenda">
        <p class="kicker">Dezembro de 2026</p>
        <h2>Calendário de lançamentos</h2><small>Previsões consultadas em 30/11/2026</small>
        <dl class="agenda">
            <dt>01 DEZ</dt>
            <dd>Hela: Of Mice and Magic · PC, PS5, Xbox Series e Switch 2</dd>
            <dt>02 DEZ</dt>
            <dd>Blind Descent · Acesso antecipado no PC</dd>
            <dt>03 DEZ</dt>
            <dd>Warhammer 40,000: Dawn of War IV · PC</dd>
            <dt>10 DEZ</dt>
            <dd>Professor Layton and the New World of Steam · Switch e Switch 2</dd>
        </dl>
        <a class="fonte" href="https://www.gamesradar.com/video-game-release-dates/" target="_blank"
            rel="noopener">Fonte: calendário GamesRadar+</a>
    </section>
    <section class="painel" id="premios">
        <p class="kicker">Temporada de premiações</p>
        <h2>The Game Awards</h2><small>Seleção editorial · Atualizada em 30/11/2026</small>
        <details class="premiacao" open><summary>Indicados a Jogo do Ano 2026</summary><p>007 First Light, Control Resonant, Grand Theft Auto VI, Phantom Blade Zero, Resident Evil Requiem e The
            Legend of Zelda: Ocarina of Time.</p>
        <a class="fonte" href="https://thegameawards.com/categories/game-of-the-year" target="_blank"
            rel="noopener">Fonte: The Game Awards, Game of the Year</a></details>
        <details class="premiacao" open><summary>Indicados a Melhor Jogo Independente 2026</summary><p>Big Walk, Cairn, Denshattack!, Mewgenics e Mina the Hollower.</p>
        <a class="fonte" href="https://thegameawards.com/categories/best-independent-game" target="_blank"
            rel="noopener">Fonte: The Game Awards, Best Independent Game</a></details>
        <details class="premiacao" open><summary>Vencedores de 2025 no catálogo</summary><p>Clair Obscur: Expedition 33 venceu Jogo do Ano. Hades II venceu Melhor Jogo de Ação.</p>
        <a class="fonte" href="https://thegameawards.com/rewind/year-2025" target="_blank" rel="noopener">Fonte:
            retrospectiva oficial de 2025</a></details>
    </section>
</section>
