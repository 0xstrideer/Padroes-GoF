<?php

declare(strict_types=1);

require_once __DIR__ . '/Comando.php';

/**
 * Invocador: executa comandos sem saber o que eles fazem, e guarda um histórico para desfazer.
 */
class ControleRemoto
{
    /** @var Comando[] */
    private array $historico = [];

    public function pressionar(Comando $comando): void
    {
        $comando->executar();
        $this->historico[] = $comando;
    }

    public function desfazer(): void
    {
        $ultimo = array_pop($this->historico);

        if ($ultimo === null) {
            echo 'Nada para desfazer.' . PHP_EOL;
            return;
        }

        $ultimo->desfazer();
    }
}
