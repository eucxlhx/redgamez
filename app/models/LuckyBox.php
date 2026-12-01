<?php

class LuckyBox extends Model
{
    public const PERCENTUAIS = [5, 10, 15, 20];

    private function semana(): string
    {
        return (new DateTimeImmutable('monday this week'))->format('Y-m-d');
    }

    public function atual(int $cliente, bool $travar = false): ?array
    {
        $sql = 'SELECT * FROM giros WHERE cliente_id=? AND semana=?';
        $q = $this->pdo->prepare($sql . ($travar ? ' FOR UPDATE' : ''));
        $q->execute([$cliente, $this->semana()]);
        return $q->fetch() ?: null;
    }

    public function girar(int $cliente): void
    {
        $valor = self::PERCENTUAIS[random_int(0, count(self::PERCENTUAIS) - 1)];
        $q = $this->pdo->prepare('INSERT INTO giros(cliente_id,semana,percentual) VALUES(?,?,?)
                                  ON DUPLICATE KEY UPDATE id=id');
        $q->execute([$cliente, $this->semana(), $valor]);
    }
}
