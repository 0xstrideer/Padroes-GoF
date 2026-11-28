<?php

declare(strict_types=1);

require_once __DIR__ . '/Mediador.php';

/**
 * Os colaboradores não se conhecem: falam apenas com o mediador.
 */
class Colaborador
{
    public function __construct(
        public readonly string $nome,
        private Mediador $mediador,
    ) {
    }

    public function enviar(string $mensagem): void
    {
        echo "{$this->nome} enviou: {$mensagem}" . PHP_EOL;
        $this->mediador->enviar($mensagem, $this);
    }

    public function receber(string $mensagem, Colaborador $remetente): void
    {
        echo "  {$this->nome} recebeu de {$remetente->nome}: {$mensagem}" . PHP_EOL;
    }
}
