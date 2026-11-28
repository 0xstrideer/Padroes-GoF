<?php

declare(strict_types=1);

require_once __DIR__ . '/Historico.php';

$editor = new Editor();
$historico = new Historico($editor);

$historico->salvar();
$editor->escrever('Olá');

$historico->salvar();
$editor->escrever(', mundo');

$historico->salvar();
$editor->escrever('! Texto errado...');

echo "Texto atual: \"{$editor->getTexto()}\"" . PHP_EOL;

$historico->desfazer();
echo "Desfazer:    \"{$editor->getTexto()}\"" . PHP_EOL;

$historico->desfazer();
echo "Desfazer:    \"{$editor->getTexto()}\"" . PHP_EOL;
