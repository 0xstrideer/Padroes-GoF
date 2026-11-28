<?php

declare(strict_types=1);

require_once __DIR__ . '/Visitante.php';

/**
 * Calcula um aumento de 10% para cada funcionário.
 */
class VisitanteAumento implements Visitante
{
    private const PERCENTUAL = 0.10;

    public function visitarFuncionario(Funcionario $funcionario): void
    {
        $novoSalario = $funcionario->salario * (1 + self::PERCENTUAL);
        echo "  {$funcionario->nome}: R$ " . number_format($novoSalario, 2, ',', '.') . PHP_EOL;
    }

    public function visitarDepartamento(Departamento $departamento): void
    {
        echo "Salários com aumento em {$departamento->nome}:" . PHP_EOL;

        foreach ($departamento->getFuncionarios() as $funcionario) {
            $funcionario->aceitar($this);
        }
    }
}
