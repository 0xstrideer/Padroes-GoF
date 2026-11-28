<?php

declare(strict_types=1);

class Pagamento
{
    public function processar(string $formaPagamento): bool
    {
        echo "Processando pagamento via {$formaPagamento}..." . PHP_EOL;
        return true;
    }
}
