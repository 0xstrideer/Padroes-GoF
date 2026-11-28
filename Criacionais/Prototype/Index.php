<?php

declare(strict_types=1);

require_once __DIR__ . '/Relatorio.php';
require_once __DIR__ . '/Contrato.php';

$relatorio = new Relatorio('Vendas Anuais', 'Dados de vendas de 2023');
$contrato = new Contrato('Empresa A e Empresa B', ['Prazo de 12 meses', 'Multa de 10%']);

// Cria cópias a partir dos objetos existentes e altera só o que muda.
$relatorioCopia = $relatorio->clonar();
$relatorioCopia->titulo = 'Vendas Anuais (cópia)';
$relatorioCopia->conteudo = 'Dados de vendas de 2024';

$contratoCopia = $contrato->clonar();
$contratoCopia->partes = 'Empresa A e Empresa C';

echo 'Originais:' . PHP_EOL;
$relatorio->exibir();
$contrato->exibir();

echo PHP_EOL . 'Clones (os originais não foram alterados):' . PHP_EOL;
$relatorioCopia->exibir();
$contratoCopia->exibir();
