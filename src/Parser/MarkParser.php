<?php

namespace Lugsoft\AfdReader\Parser;

/**
 * Parser Marcação de ponto para REP-C e REP-A - Tipo 3
 */
class MarkParser extends BaseParser
{
    public function parse(string $line): array
    {
        return [
            'nsr' => $this->field($line, 1, 9), // Número Sequencial de Registro
            'dateTimeMark' => $this->dateField($line, 11, 24), // Data e hora da marcação de ponto.
            'cpf' => $this->field($line, 36, 11), // CPF do empregado.
            'rc16' => $this->field($line, 47, 4), // RC-16 do registro (representação hexadecimal sem o "0x").
        ];
    }
}
