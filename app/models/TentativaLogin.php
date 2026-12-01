<?php

class TentativaLogin extends Model
{
     
    public function minutosBloqueado(string $email): int
    {
        $sth = $this->pdo->prepare("SELECT bloqueado_ate FROM tentativas_login WHERE email = :email");
        $sth->execute([':email' => mb_strtolower(trim($email))]);
        $ate = $sth->fetchColumn();

        if ($ate && strtotime($ate) > time()) {
            return (int) ceil((strtotime($ate) - time()) / 60);
        }
        return 0;
    }

    public function registrarFalha(string $email): int
    {
        $email = mb_strtolower(trim($email));

        $this->pdo->prepare(
            "INSERT INTO tentativas_login (email, tentativas) VALUES (:email, 1)
             ON DUPLICATE KEY UPDATE tentativas = tentativas + 1"
        )->execute([':email' => $email]);

        $sth = $this->pdo->prepare("SELECT tentativas FROM tentativas_login WHERE email = :email");
        $sth->execute([':email' => $email]);
        $tentativas = (int) $sth->fetchColumn();

        if ($tentativas >= MAX_TENTATIVAS_LOGIN) {
            $ate = date('Y-m-d H:i:s', time() + MINUTOS_BLOQUEIO * 60);
            $this->pdo->prepare("UPDATE tentativas_login SET tentativas = 0, bloqueado_ate = :ate WHERE email = :email")
                      ->execute([':ate' => $ate, ':email' => $email]);
            return 0;
        }
        return MAX_TENTATIVAS_LOGIN - $tentativas;
    }

    public function limpar(string $email): void
    {
        $this->pdo->prepare("DELETE FROM tentativas_login WHERE email = :email")
                  ->execute([':email' => mb_strtolower(trim($email))]);
    }
}
