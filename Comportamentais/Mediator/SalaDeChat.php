<?php

declare(strict_types=1);

require_once __DIR__ . '/Mediador.php';
require_once __DIR__ . '/Colaborador.php';

class SalaDeChat implements Mediador
{
    /** @var Colaborador[] */
    private array $participantes = [];

    public function entrar(string $nome): Colaborador
    {
        $colaborador = new Colaborador($nome, $this);
        $this->participantes[] = $colaborador;

        return $colaborador;
    }

    public function enviar(string $mensagem, Colaborador $remetente): void
    {
        foreach ($this->participantes as $participante) {
            if ($participante !== $remetente) {
                $participante->receber($mensagem, $remetente);
            }
        }
    }
}
