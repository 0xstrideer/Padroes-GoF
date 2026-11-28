<?php

declare(strict_types=1);

require_once __DIR__ . '/Observador.php';

/**
 * Sujeito (Subject): mantém a lista de observadores e avisa todos quando algo muda.
 */
class Newsletter
{
    /** @var Observador[] */
    private array $observadores = [];

    public function inscrever(Observador $observador): void
    {
        $this->observadores[] = $observador;
    }

    public function cancelar(Observador $observador): void
    {
        $this->observadores = array_filter(
            $this->observadores,
            fn (Observador $o) => $o !== $observador,
        );
    }

    public function publicar(string $noticia): void
    {
        echo "Publicando: {$noticia}" . PHP_EOL;

        foreach ($this->observadores as $observador) {
            $observador->atualizar($noticia);
        }
    }
}
