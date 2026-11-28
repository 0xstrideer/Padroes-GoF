<?php

declare(strict_types=1);

class Computador
{
    public function __construct(
        public readonly string $processador,
        public readonly string $ram,
        public readonly string $armazenamento,
        public readonly ?string $gpu = null,
    ) {
    }

    public function getDescricao(): string
    {
        $gpu = $this->gpu ?? 'vídeo integrado';

        return "Computador com {$this->processador}, {$this->ram}, {$this->armazenamento} e {$gpu}";
    }
}
