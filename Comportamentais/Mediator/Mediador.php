<?php

declare(strict_types=1);

interface Mediador
{
    public function enviar(string $mensagem, Colaborador $remetente): void;
}
