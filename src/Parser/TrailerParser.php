<?php

namespace Lugsoft\AfdReader\Parser;

/**
 * Parser Trailer - Tipo 9
 */
class TrailerParser extends BaseParser
{
    public function parse(string $line): array
    {
        return [
            'countCompanyChange' => (int) $this->field($line, 10, 9), // Quantidade de registros do tipo "2" no arquivo.
            'countMark' => (int) $this->field($line, 19, 9), // Quantidade de registros do tipo "3" no arquivo.
            'countClockAdjustment' => (int) $this->field($line, 28, 9), // Quantidade de registros do tipo "4" no arquivo.
            'countEmployeeChange' => (int) $this->field($line, 37, 9), // Quantidade de registros do tipo "5" no arquivo.
            'countSensitiveEvent' => (int) $this->field($line, 46, 9), // Quantidade de registros do tipo "6" no arquivo.
            'countMarkRepP' => (int) $this->field($line, 55, 9), // uantidade de registros do tipo "7" no arquivo.
        ];
    }
}
