<?php

declare(strict_types=1);

require_once __DIR__ . '/FonteXml.php';
require_once __DIR__ . '/ApiJson.php';

/**
 * Adaptador: implementa a interface esperada (FonteXml) usando a ApiJson por baixo.
 */
class AdaptadorJsonParaXml implements FonteXml
{
    public function __construct(private ApiJson $api)
    {
    }

    public function obterXml(): string
    {
        $dados = json_decode($this->api->obterJson(), true);

        $xml = new SimpleXMLElement('<dados/>');
        $this->adicionarNos($dados, $xml);

        return $xml->asXML();
    }

    private function adicionarNos(array $dados, SimpleXMLElement $xml): void
    {
        foreach ($dados as $chave => $valor) {
            if (is_array($valor)) {
                $this->adicionarNos($valor, $xml->addChild($chave));
            } else {
                $xml->addChild($chave, htmlspecialchars((string) $valor));
            }
        }
    }
}
