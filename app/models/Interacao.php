<?php

class Interacao extends Model
{
    private const COMPRA = "SELECT 1 FROM pedidos p JOIN itens_pedido i ON i.pedido_id=p.id
                            WHERE p.status IN ('pago','enviado','entregue')";

    public function comprou(int $cliente, int $jogo): bool
    {
        $q = $this->pdo->prepare(self::COMPRA . ' AND p.cliente_id=? AND i.game_id=? LIMIT 1');
        $q->execute([$cliente, $jogo]);
        return (bool) $q->fetchColumn();
    }

    public function avaliacoes(int $jogo): array
    {
        $q = $this->pdo->prepare(
            'SELECT a.*, c.nome FROM avaliacoes a JOIN clientes c ON c.id=a.cliente_id
            WHERE a.game_id=? AND EXISTS (' .
                self::COMPRA .
                ' AND p.cliente_id=a.cliente_id AND i.game_id=a.game_id)
            ORDER BY a.atualizado_em DESC, c.nome',
        );
        $q->execute([$jogo]);
        return $q->fetchAll();
    }

    public function avaliar(int $cliente, int $jogo, int $nota, string $comentario): bool
    {
        if ($nota < 1 || $nota > 5 || $comentario === '' || mb_strlen($comentario) > 700) {
            return false;
        }
        $q = $this->pdo->prepare(
            'INSERT INTO avaliacoes(cliente_id, game_id, nota, comentario)
            SELECT ?,?,?,? FROM DUAL WHERE EXISTS (' .
                self::COMPRA .
                ' AND p.cliente_id=? AND i.game_id=?)
            ON DUPLICATE KEY UPDATE nota=VALUES(nota), comentario=VALUES(comentario), demonstracao=0',
        );
        $q->execute([$cliente, $jogo, $nota, $comentario, $cliente, $jogo]);
        return $this->comprou($cliente, $jogo);
    }

    public function comentarios(int $jogo): array
    {
        $consulta = $this->pdo->prepare(
            'SELECT COALESCE(c.nome, m.apelido) AS autor, m.cliente_id, m.amostra, m.texto
             FROM comentarios m LEFT JOIN clientes c ON c.id=m.cliente_id
             WHERE m.game_id=? ORDER BY (m.amostra IS NULL) DESC, m.atualizado_em DESC, m.id'
        );
        $consulta->execute([$jogo]);
        return $consulta->fetchAll();
    }

    public function comentar(int $cliente, int $jogo, string $texto): void
    {
        $consulta = $this->pdo->prepare(
            'INSERT INTO comentarios(cliente_id, game_id, texto) VALUES(?,?,?)
             ON DUPLICATE KEY UPDATE texto=VALUES(texto)'
        );
        $consulta->execute([$cliente, $jogo, $texto]);
    }

    public function favoritos(int $cliente): array
    {
        $q = $this->pdo->prepare('SELECT g.*, c.nome AS categoria, f.preco_inicial FROM favoritos f
            JOIN games g ON g.id=f.game_id JOIN categorias c ON c.id=g.categoria_id
            WHERE f.cliente_id=? ORDER BY g.titulo');
        $q->execute([$cliente]);
        return $q->fetchAll();
    }

    public function favorito(int $cliente, array $jogo, bool $salvar): void
    {
        if ($salvar) {
            $q = $this->pdo->prepare('INSERT INTO favoritos(cliente_id,game_id,preco_inicial) VALUES(?,?,?)
                                      ON DUPLICATE KEY UPDATE preco_inicial=preco_inicial');
            $q->execute([$cliente, $jogo['id'], Ofertas::precoVitrine($jogo)]);
        } else {
            $this->pdo
                ->prepare('DELETE FROM favoritos WHERE cliente_id=? AND game_id=?')
                ->execute([$cliente, $jogo['id']]);
        }
    }
}
