<?php

declare(strict_types=1);

require_once __DIR__ . '/SalaDeChat.php';

$sala = new SalaDeChat();

$ana = $sala->entrar('Ana');
$bruno = $sala->entrar('Bruno');
$carla = $sala->entrar('Carla');

$ana->enviar('Olá, pessoal!');
$bruno->enviar('Como estão todos?');
$carla->enviar('Vamos fazer um brainstorming amanhã!');
