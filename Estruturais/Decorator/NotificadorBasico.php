<?php

declare(strict_types=1);

require_once __DIR__ . '/Notificador.php';

/**
 * Componente concreto: o objeto que será "decorado".
 */
class NotificadorBasico implements Notificador
{
    public function enviar(string $mensagem): void
    {
        echo "Mensagem: {$mensagem}" . PHP_EOL;
    }
}
