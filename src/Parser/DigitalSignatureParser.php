<?php

namespace Lugsoft\AfdReader\Parser;

/**
 * Parser Assinatura digital
 */
class DigitalSignatureParser extends BaseParser
{
    public function parse(string $line): array
    {
        return ['digitalSignature' => trim($line)];
    }
}
