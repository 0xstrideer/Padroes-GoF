<?php

declare(strict_types=1);

interface Comando
{
    public function executar(): void;

    public function desfazer(): void;
}
