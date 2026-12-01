<section class="wrap secao">
    <p class="kicker">Minha conta</p>
    <h1>Meus pedidos</h1>
    <?php if (!$pedidos): ?><p>Você ainda não fez nenhum pedido.</p><?php endif; ?>
    <?php foreach ($pedidos as $pedido): ?>
    <article class="painel">
        <h2>Pedido #<?= $pedido['id'] ?></h2>
        <small><?= dataBr($pedido['created_at'],true) ?> · <?= ucfirst($pedido['status']) ?> ·
            <?= nomePagamento($pedido['forma_pagamento']) ?></small>
        <?php foreach ($pedido['itens'] as $i): ?><p><?= $i['quantidade'] ?> × <?= e($i['titulo']) ?> ·
            <?= preco($i['subtotal']) ?>
            <?php if ($i['campanha']): ?><small><?= e($i['campanha']) ?> (−
                <?= preco($i['promocao']) ?>)</small><?php endif; ?></p><?php endforeach; ?>
        <?php require __DIR__.'/_totais.php'; ?>
    </article>
    <?php endforeach; ?>
</section>
