<?php

namespace Lugsoft\AfdReader\Parser;

/**
 * Parser Ajuste do relógio - Tipo 4
 */
class ClockAdjustmentParser extends BaseParser
{
    public function parse(string $line): array
    {
        return [
            'nsr' => $this->field($line, 1, 9), // Número Sequencial de Registro
            'dateTimeOld' => $this->dateField($line, 11, 24), // Data e hora antes do ajuste.
            'dateTimeNew' => $this->dateField($line, 35, 24), // Data e hora ajustada.
            'CompanyCpf' => $this->field($line, 59, 11), // CPF do responsável pela inclusão ou alteração.
            'rc16' => $this->field($line, 70, 4), // RC-16 do registro (representação hexadecimal sem o "0x").
        ];
    }
}
