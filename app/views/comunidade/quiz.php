<section class="wrap secao quiz-pagina"><a class="voltar" href="<?= url('comunidade') ?>">← Comunidade</a>
    <div class="quiz-topo">
        <div>
            <p class="kicker">Quiz de descoberta</p>
            <h1>Qual jogo combina<br>com você?</h1>
        </div>
        <p>Escolha o que dá vontade de jogar hoje. No fim, descubra até três títulos e o motivo de cada indicação.
        </p>
    </div>
    <div class="quiz-box" id="quiz" data-csrf="<?= e(Csrf::token()) ?>">
        <div class="progresso"><span id="passo"></span><progress id="andamento" max="4" value="1"></progress></div>
        <form id="escolhas">
            <fieldset>
                <legend id="pergunta"></legend>
                <div id="opcoes" class="opcoes"></div>
            </fieldset>
            <div class="controles-quiz"><button type="button" class="link" id="anterior">Voltar</button><button
                    class="botao" id="continuar">Continuar →</button></div>
        </form>
        <div id="resultados" aria-live="polite"></div>
    </div>
    <noscript>Ative o JavaScript para responder ao quiz.</noscript>
    <script type="application/json" id="catalogo-quiz">
        <?= json_encode($catalogo,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_QUOT|JSON_INVALID_UTF8_SUBSTITUTE) ?>

    </script>
    <script type="module" src="<?= asset('js/quiz.js') ?>"></script>
</section>
