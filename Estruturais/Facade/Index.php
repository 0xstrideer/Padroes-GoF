<?php

declare(strict_types=1);

require_once __DIR__ . '/SistemaPedidoFacade.php';

$loja = new SistemaPedidoFacade();

// O cliente faz uma única chamada, sem conhecer os subsistemas.
echo 'Pedido 1:' . PHP_EOL;
$loja->processarPedido('Camiseta', 3, 'Cartão de Crédito');

echo PHP_EOL . 'Pedido 2:' . PHP_EOL;
$loja->processarPedido('Tênis', 15, 'Pix');
