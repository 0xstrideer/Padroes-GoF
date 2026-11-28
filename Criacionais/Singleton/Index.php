<?php

declare(strict_types=1);

require_once __DIR__ . '/Configuracao.php';

$config = Configuracao::getInstancia();
$config->set('db_host', 'localhost');
$config->set('db_name', 'meu_banco');
$config->set('db_user', 'root');

echo 'Host: ' . $config->get('db_host') . PHP_EOL;
echo 'Banco: ' . $config->get('db_name') . PHP_EOL;
echo 'Usuário: ' . $config->get('db_user') . PHP_EOL;

// Pedindo a instância de novo, recebemos o mesmo objeto, com os mesmos dados.
$outraConfig = Configuracao::getInstancia();

echo PHP_EOL . 'Host (outra variável): ' . $outraConfig->get('db_host') . PHP_EOL;
echo 'É a mesma instância? ' . ($config === $outraConfig ? 'Sim' : 'Não') . PHP_EOL;
