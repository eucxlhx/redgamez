<section class="wrap secao">
    <p class="kicker">Minha compra</p>
    <h1>Carrinho</h1>
    <?php if (!$itens): ?><p>Seu carrinho está vazio.</p>
    <?php if ($disponivel): ?><p>Você tem um cupom Lucky Box de <?= (int)$giro['percentual'] ?>% para usar nesta semana.</p><?php endif; ?>
    <a class="botao" href="<?= url() ?>#catalogo">Explorar
        catálogo</a>
    <?php else: ?>
    <div class="carrinho-grade">
        <form class="painel" method="post" action="<?= url('carrinho/atualizar') ?>"><?= Csrf::campo() ?>
            <?php foreach ($itens as $i): ?>
            <article class="linha-item">
                <?php if ($img=imagemGame($i['imagem'])): ?><img src="<?= e($img) ?>" alt=""><?php endif; ?>
                <div class="linha-dados"><a
                        href="<?= url('jogo/'.$i['id']) ?>"><strong><?= e($i['titulo']) ?></strong></a>
                    <p><?= preco($i['preco']) ?> por unidade</p>
                    <?php if ($i['promocao']): ?><small><?= e($i['campanha']) ?> · desconto de
                        <?= preco($i['promocao']) ?></small><?php endif; ?>
                    <?php if ($i['cupom']): ?><small>Lucky Box · desconto de
                        <?= preco($i['cupom']) ?></small><?php endif; ?>
                </div>
                <label>Qtd.<input type="number" name="qtd[<?= $i['id'] ?>]" min="0" max="<?= $i['estoque'] ?>"
                        value="<?= $i['qtd'] ?>"></label>
                <div><b><?= preco($i['subtotal']) ?></b><br><button class="link" formnovalidate
                        formaction="<?= url('carrinho/remover/'.$i['id']) ?>">Remover</button></div>
            </article>
            <?php endforeach; ?>
            <button class="secundario">Atualizar quantidades</button>
        </form>
        <aside class="painel">
            <h2>Resumo</h2>
            <dl>
                <dt>Subtotal</dt>
                <dd><?= preco($bruto) ?></dd>
                <dt>Promoções</dt>
                <dd>− <?= preco($promocao) ?></dd>
                <dt>Lucky Box</dt>
                <dd>− <?= preco($cupom) ?></dd>
            </dl>
            <div class="total"><span>Total a pagar</span><b><?= preco($total) ?></b></div>
            <?php if ($disponivel): ?>
            <form method="post" action="<?= url('carrinho/cupom') ?>"><?= Csrf::campo() ?>
                <?php if (!$aplicar): ?><input type="hidden" name="usar" value="1"><?php endif; ?>
                <button class="secundario"><?= $aplicar?'Retirar':'Aplicar' ?> cupom de
                    <?= $giro['percentual'] ?>%</button>
            </form>
            <?php elseif (Auth::cliente()): ?>
            <a class="fonte" href="<?= url('ofertas') ?>">Consultar Lucky Box</a>
            <?php endif; ?>
            <?php if (Auth::cliente()): ?>
            <form method="post" action="<?= url('carrinho/finalizar') ?>"><?= Csrf::campo() ?>
                <input type="hidden" name="usar_cupom" value="<?= $aplicar?1:0 ?>"><label>Forma de pagamento<select
                        name="forma_pagamento">
                        <option value="pix">Pix</option>
                        <option value="cartao">Cartão de crédito</option>
                        <option value="boleto">Boleto</option>
                    </select></label>
                <button class="botao">Finalizar pedido</button>
            </form>
            <?php else: ?>
            <a class="botao" href="<?= url('login') ?>">Entrar para finalizar</a>
            <?php endif; ?>
        </aside>
    </div>
    <?php endif; ?>
</section>
