<?php

declare(strict_types=1);

require_once __DIR__ . '/FabricaFontes.php';
require_once __DIR__ . '/Caractere.php';

$fabrica = new FabricaFontes();
$caracteres = [];

// Título em Arial 14, corpo em Times 12.
foreach (str_split('TITULO') as $i => $letra) {
    $caracteres[] = new Caractere($letra, $i * 10, 0, $fabrica->obter('Arial', 14));
}

foreach (str_split('texto do corpo') as $i => $letra) {
    $caracteres[] = new Caractere($letra, $i * 8, 20, $fabrica->obter('Times', 12));
}

$caracteres[0]->exibir();
$caracteres[6]->exibir();

echo PHP_EOL;
echo 'Caracteres criados: ' . count($caracteres) . PHP_EOL;
echo 'Fontes criadas: ' . $fabrica->totalCriadas() . PHP_EOL;
