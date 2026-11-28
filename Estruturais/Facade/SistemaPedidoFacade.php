<?php

declare(strict_types=1);

require_once __DIR__ . '/Estoque.php';
require_once __DIR__ . '/Pagamento.php';
require_once __DIR__ . '/Envio.php';

/**
 * Fachada: esconde a coordenação entre estoque, pagamento e envio.
 */
class SistemaPedidoFacade
{
    private Estoque $estoque;
    private Pagamento $pagamento;
    private Envio $envio;

    public function __construct()
    {
        $this->estoque = new Estoque();
        $this->pagamento = new Pagamento();
        $this->envio = new Envio();
    }

    public function processarPedido(string $produto, int $quantidade, string $formaPagamento): bool
    {
        if (!$this->estoque->temDisponivel($produto, $quantidade)) {
            echo 'Estoque insuficiente. Pedido cancelado.' . PHP_EOL;
            return false;
        }

        if (!$this->pagamento->processar($formaPagamento)) {
            echo 'Pagamento recusado. Pedido cancelado.' . PHP_EOL;
            return false;
        }

        $this->envio->enviar($produto, $quantidade);
        echo 'Pedido concluído com sucesso!' . PHP_EOL;

        return true;
    }
}
