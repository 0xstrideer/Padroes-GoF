<?php

declare(strict_types=1);

require_once __DIR__ . '/Visitante.php';

/**
 * Soma o bônus de 5% de todos os funcionários visitados.
 */
class VisitanteBonus implements Visitante
{
    private const PERCENTUAL = 0.05;

    private float $total = 0;

    public function visitarFuncionario(Funcionario $funcionario): void
    {
        $this->total += $funcionario->salario * self::PERCENTUAL;
    }

    public function visitarDepartamento(Departamento $departamento): void
    {
        foreach ($departamento->getFuncionarios() as $funcionario) {
            $funcionario->aceitar($this);
        }

        echo "Bônus total de {$departamento->nome}: R$ " . number_format($this->total, 2, ',', '.') . PHP_EOL;
    }
}
