<?php

declare(strict_types=1);

require_once __DIR__ . '/Calculadora.php';
require_once __DIR__ . '/Soma.php';
require_once __DIR__ . '/Subtracao.php';
require_once __DIR__ . '/Multiplicacao.php';

$calculadora = new Calculadora(new Soma());
echo 'Soma: ' . $calculadora->calcular(5, 3) . PHP_EOL;

$calculadora->setOperacao(new Subtracao());
echo 'Subtração: ' . $calculadora->calcular(5, 3) . PHP_EOL;

$calculadora->setOperacao(new Multiplicacao());
echo 'Multiplicação: ' . $calculadora->calcular(5, 3) . PHP_EOL;
