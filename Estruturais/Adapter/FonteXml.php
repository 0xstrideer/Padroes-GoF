<?php

declare(strict_types=1);

/**
 * Interface que o cliente espera (Target): ele só sabe trabalhar com XML.
 */
interface FonteXml
{
    public function obterXml(): string;
}
