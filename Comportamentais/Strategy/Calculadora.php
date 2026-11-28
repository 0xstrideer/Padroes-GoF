<?php

declare(strict_types=1);

require_once __DIR__ . '/Operacao.php';

/**
 * Contexto: usa uma estratégia que pode ser trocada em tempo de execução.
 */
class Calculadora
{
    public function __construct(private Operacao $operacao)
    {
    }

    public function setOperacao(Operacao $operacao): void
    {
        $this->operacao = $operacao;
    }

    public function calcular(float $a, float $b): float
    {
        return $this->operacao->calcular($a, $b);
    }
}
