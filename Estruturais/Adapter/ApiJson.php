<?php

declare(strict_types=1);

/**
 * Classe existente com interface incompatível (Adaptee): só entrega JSON.
 */
class ApiJson
{
    public function obterJson(): string
    {
        return json_encode([
            'nome' => 'Fulano',
            'cargo' => 'Estudante',
            'contatos' => [
                'email' => 'fulano@exemplo.com',
                'telefone' => '(00) 00000-0000',
            ],
        ]);
    }
}
