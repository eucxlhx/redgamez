<dl class="totais">
    <dt>Subtotal original</dt>
    <dd><?= preco($pedido['bruto']) ?></dd>
    <dt>Promoções</dt>
    <dd>− <?= preco($pedido['promocao']) ?></dd>
    <dt>Lucky Box<?= $pedido['percentual']?' ('.(int)$pedido['percentual'].'%)':'' ?></dt>
    <dd>− <?= preco($pedido['cupom']) ?></dd>
    <dt>Total do pedido</dt>
    <dd><strong><?= preco($pedido['total']) ?></strong></dd>
</dl>
