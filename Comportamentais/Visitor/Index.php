<?php

declare(strict_types=1);

require_once __DIR__ . '/Departamento.php';
require_once __DIR__ . '/VisitanteAumento.php';
require_once __DIR__ . '/VisitanteBonus.php';

$ti = new Departamento('TI');
$ti->adicionar(new Funcionario('João', 3000));
$ti->adicionar(new Funcionario('Maria', 4000));

// Novas operações sobre os mesmos objetos, sem alterar Funcionario nem Departamento.
$ti->aceitar(new VisitanteAumento());

echo PHP_EOL;

$ti->aceitar(new VisitanteBonus());
