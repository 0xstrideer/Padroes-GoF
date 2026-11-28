<?php

declare(strict_types=1);

require_once __DIR__ . '/Elemento.php';

class Funcionario implements Elemento
{
    public function __construct(
        public readonly string $nome,
        public readonly float $salario,
    ) {
    }

    public function aceitar(Visitante $visitante): void
    {
        $visitante->visitarFuncionario($this);
    }
}
