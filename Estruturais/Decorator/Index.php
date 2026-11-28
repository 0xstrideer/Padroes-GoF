<?php

declare(strict_types=1);

require_once __DIR__ . '/NotificadorBasico.php';
require_once __DIR__ . '/NotificadorEmail.php';
require_once __DIR__ . '/NotificadorSms.php';
require_once __DIR__ . '/NotificadorPush.php';

// Cada decorador adiciona um comportamento por cima do anterior.
$notificador = new NotificadorPush(
    new NotificadorSms(
        new NotificadorEmail(
            new NotificadorBasico()
        )
    )
);

$notificador->enviar('Você tem uma nova mensagem!');

echo PHP_EOL;

// Outra combinação, sem criar nenhuma classe nova.
(new NotificadorSms(new NotificadorBasico()))->enviar('Seu código é 1234');
