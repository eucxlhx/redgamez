<?php

class Pedido extends Model
{
    public const STATUS = ['pendente', 'pago', 'enviado', 'entregue', 'cancelado'];
    public const PAGAMENTOS = ['pix', 'cartao', 'boleto'];

    public bool $usarCupom = false;
    public ?int $id = null;
    public int $cliente_id = 0;
    public string $status = 'pendente';
    public string $forma_pagamento = 'pix';
     
    public array $itens = [];

    public function __construct(array $atrib = [])
    {
        parent::__construct();

        if (!empty($atrib)) {
            $this->id = isset($atrib['id']) ? (int) $atrib['id'] : null;
            $this->cliente_id = (int) ($atrib['cliente_id'] ?? 0);
            $this->status = in_array($atrib['status'] ?? '', self::STATUS) ? $atrib['status'] : 'pendente';
            $this->forma_pagamento = in_array($atrib['forma_pagamento'] ?? '', self::PAGAMENTOS)
                ? $atrib['forma_pagamento']
                : 'pix';
            $this->usarCupom = (bool) ($atrib['usar_cupom'] ?? false);
            $this->itens = $atrib['itens'] ?? [];
        }
    }

    public function listarPedidos(string $status = ''): array
    {
        $sql = "SELECT p.*, c.nome AS cliente,
                       (SELECT SUM(quantidade) FROM itens_pedido WHERE pedido_id = p.id) AS qtd_itens
                FROM pedidos p
                INNER JOIN clientes c ON c.id = p.cliente_id";
        $params = [];
        if ($status !== '') {
            $sql .= ' WHERE p.status = :status';
            $params[':status'] = $status;
        }
        $sth = $this->pdo->prepare($sql . ' ORDER BY p.created_at DESC');
        $sth->execute($params);
        return $sth->fetchAll();
    }

    public function listarPorCliente(int $clienteId): array
    {
        $sth = $this->pdo->prepare('SELECT * FROM pedidos WHERE cliente_id = :id ORDER BY created_at DESC');
        $sth->execute([':id' => $clienteId]);
        return $sth->fetchAll();
    }

    public function buscarPedidoPorId(int $id): array|false
    {
        $sth = $this->pdo->prepare(
            "SELECT p.*, c.nome AS cliente, c.email AS cliente_email, c.telefone AS cliente_telefone
             FROM pedidos p
             INNER JOIN clientes c ON c.id = p.cliente_id
             WHERE p.id = :id",
        );
        $sth->execute([':id' => $id]);
        return $sth->fetch();
    }

    public function buscarItens(int $pedidoId): array
    {
        $sth = $this->pdo->prepare(
            "SELECT i.*, g.titulo, g.imagem, (i.quantidade * i.preco_unitario - i.promocao - i.cupom) AS subtotal
             FROM itens_pedido i
             INNER JOIN games g ON g.id = i.game_id
             WHERE i.pedido_id = :id",
        );
        $sth->execute([':id' => $pedidoId]);
        return $sth->fetchAll();
    }

    public function cadastrarPedido(): int
    {
        $this->itens = array_filter($this->itens, fn($qtd) => (int) $qtd > 0);
        if (!$this->itens) {
            throw new Exception('Adicione pelo menos um jogo ao pedido.');
        }

        $gameModel = new Game();

        try {
            $this->pdo->beginTransaction();

            $sth = $this->pdo->prepare(
                'INSERT INTO pedidos (cliente_id, status, forma_pagamento, total) VALUES (:cliente, :status, :pagamento, 0)',
            );
            $sth->execute([
                ':cliente' => $this->cliente_id,
                ':status' => $this->status,
                ':pagamento' => $this->forma_pagamento,
            ]);
            $pedidoId = (int) $this->pdo->lastInsertId();

            $giro = null;
            if ($this->usarCupom) {
                $giro = (new LuckyBox())->atual($this->cliente_id, true);
                if (!$giro || $giro['usado_em']) {
                    throw new DomainException('Cupom indisponível. Confira o carrinho antes de finalizar.');
                }
            }
            $consulta = $this->pdo->prepare(
                'SELECT id,codigo,titulo,preco,estoque FROM games WHERE id=? FOR UPDATE',
            );
            $linhas = [];
            ksort($this->itens, SORT_NUMERIC);
            foreach ($this->itens as $id => $quantidade) {
                $consulta->execute([$id]);
                $game = $consulta->fetch();
                if (!$game || $game['estoque'] < $quantidade) {
                    throw new DomainException('Estoque insuficiente. Atualize as quantidades no carrinho.');
                }
                $game['qtd'] = (int) $quantidade;
                $linhas[] = $game;
            }
            $taxa = (int) ($giro['percentual'] ?? 0);
            $resumo = Ofertas::calcular($linhas, $taxa);
            if ($giro && $resumo['cupom'] == 0) {
                throw new DomainException(
                    'O cupom exige um saldo positivo. Desmarque o cupom para continuar.',
                );
            }
            $insere = $this->pdo->prepare('INSERT INTO itens_pedido
                (pedido_id,game_id,quantidade,preco_unitario,promocao,cupom,campanha) VALUES(?,?,?,?,?,?,?)');
            foreach ($resumo['itens'] as $item) {
                $insere->execute([
                    $pedidoId,
                    $item['id'],
                    $item['qtd'],
                    $item['preco'],
                    $item['promocao'],
                    $item['cupom'],
                    $item['campanha'],
                ]);
                $gameModel->baixarEstoque($item['id'], $item['qtd']);
            }
            $this->pdo
                ->prepare('UPDATE pedidos SET bruto=?,promocao=?,cupom=?,percentual=?,total=? WHERE id=?')
                ->execute([
                    $resumo['bruto'],
                    $resumo['promocao'],
                    $resumo['cupom'],
                    $taxa,
                    $resumo['total'],
                    $pedidoId,
                ]);
            if ($giro) {
                $this->pdo
                    ->prepare('UPDATE giros SET usado_em=CURRENT_TIMESTAMP WHERE id=?')
                    ->execute([$giro['id']]);
            }
            $this->pdo->commit();
            return $this->id = $pedidoId;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function editarPedido(): void
    {
        $this->alterar(false);
    }

    public function deletarPedido(): bool
    {
        return $this->alterar(true);
    }

    private function alterar(bool $excluir): bool
    {
        $this->pdo->beginTransaction();
        try {
            $q = $this->pdo->prepare('SELECT status FROM pedidos WHERE id=? FOR UPDATE');
            $q->execute([$this->id]);
            $anterior = $q->fetchColumn();
            if (!$anterior) {
                throw new DomainException('Pedido não encontrado.');
            }
            if (!$excluir && $anterior === 'cancelado' && $this->status !== 'cancelado') {
                throw new DomainException('Um pedido cancelado não pode ser reaberto.');
            }
            if ($anterior !== 'cancelado' && ($excluir || $this->status === 'cancelado')) {
                $this->devolverEstoque($this->id);
            }
            if ($excluir) {
                $this->pdo->prepare('DELETE FROM pedidos WHERE id=?')->execute([$this->id]);
            } else {
                $this->pdo
                    ->prepare('UPDATE pedidos SET status=?, forma_pagamento=? WHERE id=?')
                    ->execute([$this->status, $this->forma_pagamento, $this->id]);
            }
            return $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    private function devolverEstoque(int $pedidoId): void
    {
        $gameModel = new Game();
        foreach ($this->buscarItens($pedidoId) as $item) {
            $gameModel->devolverEstoque((int) $item['game_id'], (int) $item['quantidade']);
        }
    }

    public function contarPedidos(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM pedidos')->fetchColumn();
    }

    public function totalVendido(): float
    {
        return (float) $this->pdo
            ->query("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE status <> 'cancelado'")
            ->fetchColumn();
    }

    public function contarPorStatus(): array
    {
        $resultado = array_fill_keys(self::STATUS, 0);
        foreach ($this->pdo->query('SELECT status, COUNT(*) AS qtd FROM pedidos GROUP BY status') as $linha) {
            $resultado[$linha['status']] = (int) $linha['qtd'];
        }
        return $resultado;
    }

    public function vendasPorMes(int $meses = 6): array
    {
        $resultado = [];
        for ($i = $meses - 1; $i >= 0; $i--) {
            $chave = date('Y-m', strtotime("first day of -$i month"));
            $resultado[$chave] = 0.0;
        }

        $sth = $this->pdo->prepare(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS mes, SUM(total) AS valor
             FROM pedidos
             WHERE status <> 'cancelado' AND created_at >= :inicio
             GROUP BY mes",
        );
        $sth->execute([':inicio' => array_key_first($resultado) . '-01']);
        foreach ($sth->fetchAll() as $linha) {
            $resultado[$linha['mes']] = (float) $linha['valor'];
        }
        return $resultado;
    }

    public function relatorio(string $de, string $ate, string $status = ''): array
    {
        $sql = "SELECT p.*, c.nome AS cliente
                FROM pedidos p
                INNER JOIN clientes c ON c.id = p.cliente_id
                WHERE DATE(p.created_at) BETWEEN :de AND :ate";
        $params = [':de' => $de, ':ate' => $ate];
        if ($status !== '') {
            $sql .= ' AND p.status = :status';
            $params[':status'] = $status;
        } else {
            $sql .= " AND p.status <> 'cancelado'";
        }
        $sth = $this->pdo->prepare($sql . ' ORDER BY p.created_at');
        $sth->execute($params);
        return $sth->fetchAll();
    }

    public function vendasPorCategoria(string $de, string $ate, string $status = ''): array
    {
        $condicao = $status === '' ? "p.status <> 'cancelado'" : 'p.status = :status';
        $sth = $this->pdo->prepare(
            "SELECT cat.nome AS categoria, SUM(i.quantidade) AS qtd, SUM(i.quantidade * i.preco_unitario - i.promocao - i.cupom) AS valor
             FROM itens_pedido i
             INNER JOIN pedidos p    ON p.id = i.pedido_id
             INNER JOIN games g      ON g.id = i.game_id
             INNER JOIN categorias cat ON cat.id = g.categoria_id
             WHERE $condicao AND DATE(p.created_at) BETWEEN :de AND :ate
             GROUP BY cat.id, cat.nome
             ORDER BY valor DESC",
        );
        $params = [':de' => $de, ':ate' => $ate];
        if ($status !== '') {
            $params[':status'] = $status;
        }
        $sth->execute($params);
        return $sth->fetchAll();
    }

    public function maisVendidos(string $de, string $ate, int $limite = 5, string $status = ''): array
    {
        $condicao = $status === '' ? "p.status <> 'cancelado'" : 'p.status = :status';
        $sth = $this->pdo->prepare(
            "SELECT g.titulo, SUM(i.quantidade) AS qtd, SUM(i.quantidade * i.preco_unitario - i.promocao - i.cupom) AS valor
             FROM itens_pedido i
             INNER JOIN pedidos p ON p.id = i.pedido_id
             INNER JOIN games g   ON g.id = i.game_id
             WHERE $condicao AND DATE(p.created_at) BETWEEN :de AND :ate
             GROUP BY g.id, g.titulo
             ORDER BY qtd DESC, valor DESC
             LIMIT " . (int) $limite,
        );
        $params = [':de' => $de, ':ate' => $ate];
        if ($status !== '') {
            $params[':status'] = $status;
        }
        $sth->execute($params);
        return $sth->fetchAll();
    }
}
