<?php

class Game extends Model
{
    public const PLATAFORMAS = ['PC', 'PS5', 'Xbox', 'Switch', 'Mobile'];

    public ?int $id = null;
    public int $categoria_id = 0;
    public string $titulo = '';
    public string $descricao = '';
    public string $plataforma = 'PC';
    public float $preco = 0.0;
    public int $estoque = 0;
    public string $imagem = '';

    public string $idade = 'Não informada';

    public string $idiomas = 'Inglês';

    public string $etiquetas = '';

    public string $trailer = '';

    public string $criador = '';

    public string $gameplay = '';

    public function __construct(array $atrib = [])
    {
        parent::__construct();

        if (!empty($atrib)) {
            $this->id = isset($atrib['id']) ? (int) $atrib['id'] : null;
            $this->categoria_id = (int) ($atrib['categoria_id'] ?? 0);
            $this->titulo = trim($atrib['titulo'] ?? '');
            $this->descricao = trim($atrib['descricao'] ?? '');
            $this->plataforma = in_array($atrib['plataforma'] ?? '', self::PLATAFORMAS)
                ? $atrib['plataforma']
                : 'PC';
            $this->preco = (float) str_replace(',', '.', (string) ($atrib['preco'] ?? 0));
            $this->estoque = (int) ($atrib['estoque'] ?? 0);
            $this->imagem = $atrib['imagem'] ?? '';
            foreach (['idade', 'idiomas', 'etiquetas', 'trailer', 'criador', 'gameplay'] as $campo) {
                $this->$campo = trim($atrib[$campo] ?? $this->$campo);
            }
        }
    }

    private function filtros(string $busca, int $categoriaId, array &$params): string
    {
        $where = ' WHERE 1 = 1';
        if ($busca !== '') {
            $where .= ' AND g.titulo LIKE :busca';
            $params[':busca'] = '%' . $busca . '%';
        }
        if ($categoriaId > 0) {
            $where .= ' AND g.categoria_id = :cat';
            $params[':cat'] = $categoriaId;
        }
        return $where;
    }

    public function listarGames(
        string $busca = '',
        int $categoriaId = 0,
        int $limite = 0,
        int $offset = 0,
    ): array {
        $params = [];
        $sql =
            "SELECT g.*, c.nome AS categoria
                FROM games g
                INNER JOIN categorias c ON c.id = g.categoria_id" .
            $this->filtros($busca, $categoriaId, $params) .
            ' ORDER BY g.titulo ASC';

        if ($limite > 0) {
            $sql .= ' LIMIT ' . (int) $limite . ' OFFSET ' . (int) $offset;
        }

        $sth = $this->pdo->prepare($sql);
        $sth->execute($params);
        return $sth->fetchAll();
    }

    public function contarGames(string $busca = '', int $categoriaId = 0): int
    {
        $params = [];
        $sql = 'SELECT COUNT(*) FROM games g' . $this->filtros($busca, $categoriaId, $params);
        $sth = $this->pdo->prepare($sql);
        $sth->execute($params);
        return (int) $sth->fetchColumn();
    }

    public function catalogo(array $f): array
    {
        $busca = preg_replace('/^gta\s+(iv|v)$/i', 'Grand Theft Auto $1', $f['buscar']);
        $jogos = $this->listarGames($busca, (int) $f['categoria']);
        $vendas = $this->pdo
            ->query(
                "SELECT i.game_id, SUM(i.quantidade) FROM itens_pedido i
            JOIN pedidos p ON p.id=i.pedido_id WHERE p.status IN ('pago','enviado','entregue') GROUP BY i.game_id",
            )
            ->fetchAll(PDO::FETCH_KEY_PAIR);
        $lista = [];
        foreach ($jogos as $g) {
            $preco = Ofertas::precoVitrine($g);
            if ($f['plataforma'] !== '' && $g['plataforma'] !== $f['plataforma']) {
                continue;
            }
            if ($f['idade'] !== '' && $g['idade'] !== $f['idade']) {
                continue;
            }
            if ($f['idioma'] !== '' && !in_array($f['idioma'], array_map('trim', explode(',', $g['idiomas'])), true)) {
                continue;
            }
            if (is_numeric($f['min']) && $preco < (float) $f['min']) {
                continue;
            }
            if (is_numeric($f['max']) && $preco > (float) $f['max']) {
                continue;
            }
            $g['vitrine'] = $preco;
            $g['vendas'] = (int) ($vendas[$g['id']] ?? 0);
            $lista[] = $g;
        }
        $ordem = $f['ordem'];
        if (in_array($ordem, ['menor', 'maior', 'vendas'], true)) {
            usort($lista, static function ($a, $b) use ($ordem) {
                return match ($ordem) {
                    'menor' => $a['vitrine'] <=> $b['vitrine'],
                    'maior' => $b['vitrine'] <=> $a['vitrine'],
                    'vendas' => $b['vendas'] <=> $a['vendas'],
                };
            });
        }
        return $lista;
    }

    public function jogosEmOferta(): array
    {
        $porCodigo = array_column($this->listarGames(), null, 'codigo');
        $ofertas = [];
        if (isset($porCodigo['gtav'], $porCodigo['gtaiv'])) {
            $ofertas[] = [
                'tipo' => 'Combo',
                'texto' => 'Compre GTA V e ganhe 50% no GTA IV',
                'detalhe' => 'Uma unidade de GTA IV com desconto por unidade de GTA V no mesmo pedido.',
                'jogos' => [$porCodigo['gtav'], $porCodigo['gtaiv']],
            ];
        }
        foreach ([Ofertas::diaria() => 'Oferta do dia', 'cyberpunk' => 'Black Friday'] as $codigo => $tipo) {
            if (!isset($porCodigo[$codigo]) || ($tipo === 'Black Friday' && !Ofertas::blackFriday())) {
                continue;
            }
            $g = $porCodigo[$codigo];
            $ofertas[] = [
                'tipo' => $tipo,
                'texto' => $g['titulo'] . ' com ' . ($tipo === 'Black Friday' ? 25 : 20) . '% de desconto',
                'detalhe' => 'Preço aplicado automaticamente no carrinho.',
                'jogos' => [$g],
            ];
        }
        return $ofertas;
    }

    public function buscarGamePorId(int $id): array|false
    {
        $sth = $this->pdo->prepare(
            "SELECT g.*, c.nome AS categoria FROM games g
             INNER JOIN categorias c ON c.id = g.categoria_id
             WHERE g.id = :id",
        );
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetch();
    }

    public function cadastrarGame(): bool
    {
        $sth = $this->pdo->prepare(
            "INSERT INTO games (categoria_id, titulo, descricao, plataforma, preco, estoque, imagem, idade, idiomas, etiquetas, trailer, criador, gameplay)
             VALUES (:categoria_id, :titulo, :descricao, :plataforma, :preco, :estoque, :imagem, :idade, :idiomas, :etiquetas, :trailer, :criador, :gameplay)",
        );
        return $sth->execute($this->valores());
    }

    public function editarGame(): bool
    {
        $sth = $this->pdo->prepare(
            "UPDATE games SET
                categoria_id = :categoria_id,
                titulo       = :titulo,
                descricao    = :descricao,
                plataforma   = :plataforma,
                preco        = :preco,
                estoque      = :estoque,
                imagem       = :imagem,
                idade = :idade, idiomas = :idiomas, etiquetas = :etiquetas, trailer = :trailer, criador = :criador, gameplay = :gameplay
             WHERE id = :id",
        );
        $valores = $this->valores();
        $valores[':id'] = $this->id;
        return $sth->execute($valores);
    }

    public function deletarGame(): bool
    {
        $sth = $this->pdo->prepare('DELETE FROM games WHERE id = :id');
        $sth->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $sth->execute();
    }

    public function temVendas(int $id): bool
    {
        $sth = $this->pdo->prepare('SELECT COUNT(*) FROM itens_pedido WHERE game_id = :id');
        $sth->execute([':id' => $id]);
        return $sth->fetchColumn() > 0;
    }

    public function baixarEstoque(int $id, int $qtd): void
    {
        $this->pdo
            ->prepare('UPDATE games SET estoque = estoque - :qtd WHERE id = :id')
            ->execute([':qtd' => $qtd, ':id' => $id]);
    }

    public function devolverEstoque(int $id, int $qtd): void
    {
        $this->pdo
            ->prepare('UPDATE games SET estoque = estoque + :qtd WHERE id = :id')
            ->execute([':qtd' => $qtd, ':id' => $id]);
    }

    public function estoqueBaixo(int $limite = 5): array
    {
        $sth = $this->pdo->prepare(
            'SELECT id, titulo, estoque FROM games WHERE estoque <= :lim ORDER BY estoque, titulo',
        );
        $sth->bindValue(':lim', $limite, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetchAll();
    }

    public function valorTotalEstoque(): float
    {
        return (float) $this->pdo
            ->query('SELECT COALESCE(SUM(preco * estoque), 0) FROM games')
            ->fetchColumn();
    }

    public function unidadesEmEstoque(): int
    {
        return (int) $this->pdo->query('SELECT COALESCE(SUM(estoque), 0) FROM games')->fetchColumn();
    }

    private function valores(): array
    {
        return [
            ':categoria_id' => $this->categoria_id,
            ':titulo' => $this->titulo,
            ':descricao' => $this->descricao,
            ':plataforma' => $this->plataforma,
            ':preco' => $this->preco,
            ':estoque' => $this->estoque,
            ':idade' => $this->idade,
            ':idiomas' => $this->idiomas,
            ':etiquetas' => $this->etiquetas,
            ':trailer' => $this->trailer,
            ':criador' => $this->criador,
            ':gameplay' => $this->gameplay,
            ':imagem' => $this->imagem ?: null,
        ];
    }
}
