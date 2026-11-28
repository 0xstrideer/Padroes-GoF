<?php

declare(strict_types=1);

interface Observador
{
    public function atualizar(string $noticia): void;
}
