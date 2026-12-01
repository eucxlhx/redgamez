<?php

class Ofertas
{
    public static function diaria(): string
    {
        return ['soma', 'blue', 'outlast'][(int) date('z') % 3];
    }

    public static function blackFriday(): bool
    {
        $inicio = new DateTimeImmutable('fourth thursday of november ' . date('Y'));
        $inicio = $inicio->modify('+1 day')->setTime(0, 0);
        $hoje = new DateTimeImmutable('today');
        return $hoje >= $inicio && $hoje < $inicio->modify('+4 days');
    }

    public static function precoVitrine(array $jogo): float
    {
        $taxa = self::taxa($jogo['codigo'] ?? '');
        $bruto = (int) round($jogo['preco'] * 100);
        return ($bruto - self::percentual($bruto, $taxa)) / 100;
    }

    private static function taxa(string $codigo): int
    {
        if ($codigo === self::diaria()) {
            return 20;
        }
        if ($codigo === 'cyberpunk' && self::blackFriday()) {
            return 25;
        }
        return 0;
    }

    private static function percentual(int $valor, int $taxa): int
    {
        return intdiv($valor * $taxa + 50, 100);
    }

    public static function calcular(array $itens, int $percentual = 0): array
    {
        $pares = 0;
        foreach ($itens as $item) {
            if ($item['codigo'] === 'gtav') {
                $pares += $item['qtd'];
            }
        }
        $bruto = $promocao = $cupom = 0;
        foreach ($itens as &$item) {
            $unitario = (int) round($item['preco'] * 100);
            $linha = $unitario * $item['qtd'];
            $taxa = self::taxa($item['codigo'] ?? '');
            $desconto = self::percentual($unitario, $taxa) * $item['qtd'];
            $campanha = $taxa === 20 ? 'Oferta do dia' : ($taxa === 25 ? 'Black Friday' : '');
            if ($item['codigo'] === 'gtaiv' && $pares > 0) {
                $desconto = self::percentual($unitario, 50) * min($item['qtd'], $pares);
                $campanha = 'Combo GTA V + GTA IV';
            }
            $bruto += $linha;
            $promocao += $desconto;
            $novoCupom = self::percentual($bruto - $promocao, $percentual);
            $rateio = $novoCupom - $cupom;
            $cupom = $novoCupom;
            $item['campanha'] = $campanha;
            $item['promocao'] = $desconto / 100;
            $item['cupom'] = $rateio / 100;
            $item['subtotal'] = ($linha - $desconto - $rateio) / 100;
        }
        unset($item);
        return [
            'itens' => $itens,
            'bruto' => $bruto / 100,
            'promocao' => $promocao / 100,
            'cupom' => $cupom / 100,
            'total' => ($bruto - $promocao - $cupom) / 100,
        ];
    }
}
