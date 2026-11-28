<?php

declare(strict_types=1);

interface Notificador
{
    public function enviar(string $mensagem): void;
}
