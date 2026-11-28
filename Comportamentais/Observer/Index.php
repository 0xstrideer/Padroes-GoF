<?php

declare(strict_types=1);

require_once __DIR__ . '/Newsletter.php';
require_once __DIR__ . '/Assinante.php';

$newsletter = new Newsletter();

$ana = new Assinante('Ana');
$bruno = new Assinante('Bruno');
$carla = new Assinante('Carla');

$newsletter->inscrever($ana);
$newsletter->inscrever($bruno);
$newsletter->inscrever($carla);

$newsletter->publicar('PHP 8.4 foi lançado!');

echo PHP_EOL . 'Bruno cancelou a inscrição.' . PHP_EOL . PHP_EOL;
$newsletter->cancelar($bruno);

$newsletter->publicar('Novo artigo sobre padrões de projeto');
