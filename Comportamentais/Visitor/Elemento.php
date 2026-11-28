<?php

declare(strict_types=1);

require_once __DIR__ . '/Visitante.php';

interface Elemento
{
    public function aceitar(Visitante $visitante): void;
}
