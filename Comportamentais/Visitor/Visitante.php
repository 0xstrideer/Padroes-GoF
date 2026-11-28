<?php

declare(strict_types=1);

interface Visitante
{
    public function visitarFuncionario(Funcionario $funcionario): void;

    public function visitarDepartamento(Departamento $departamento): void;
}
