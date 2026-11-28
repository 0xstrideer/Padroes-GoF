<?php

declare(strict_types=1);

final class Configuracao
{
    private static ?Configuracao $instancia = null;

    /** @var array<string, mixed> */
    private array $valores = [];

    // Construtor privado: ninguém de fora consegue fazer "new Configuracao()".
    private function __construct()
    {
    }

    // Impede a criação de cópias da instância única.
    private function __clone()
    {
    }

    public static function getInstancia(): Configuracao
    {
        if (self::$instancia === null) {
            self::$instancia = new Configuracao();
        }

        return self::$instancia;
    }

    public function set(string $chave, mixed $valor): void
    {
        $this->valores[$chave] = $valor;
    }

    public function get(string $chave): mixed
    {
        return $this->valores[$chave] ?? null;
    }
}
