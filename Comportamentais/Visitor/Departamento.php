<?php

declare(strict_types=1);

require_once __DIR__ . '/Elemento.php';
require_once __DIR__ . '/Funcionario.php';

class Departamento implements Elemento
{
    /** @var Funcionario[] */
    private array $funcionarios = [];

    public function __construct(public readonly string $nome)
    {
    }

    public function adicionar(Funcionario $funcionario): void
    {
        $this->funcionarios[] = $funcionario;
    }

    /**
     * @return Funcionario[]
     */
    public function getFuncionarios(): array
    {
        return $this->funcionarios;
    }

    public function aceitar(Visitante $visitante): void
    {
        $visitante->visitarDepartamento($this);
    }
}
