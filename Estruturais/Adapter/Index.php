<?php

declare(strict_types=1);

require_once __DIR__ . '/AdaptadorJsonParaXml.php';

// O cliente só aceita FonteXml...
function exibirXml(FonteXml $fonte): void
{
    echo $fonte->obterXml();
}

// ...e o adaptador permite usar a ApiJson mesmo assim.
exibirXml(new AdaptadorJsonParaXml(new ApiJson()));
