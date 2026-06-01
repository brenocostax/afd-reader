<?php

namespace Lugsoft\AfdReader\Parser;

/**
 * Parser Marcação de ponto para REP-P - Tipo 7
 */
class MarkRepPParser extends BaseParser
{
    public function parse(string $line): array
    {
        // Identificador do coletor da marcação:
        $collector = match ($this->field($line, 71, 2)) {
            '01' => 'Aplicativo mobile',
            '02' => 'Browser',
            '03' => 'Desktop',
            '04' => 'Dispositivo eletrônico',
            '05' => 'Outro dispositivo',
            default => ''
        };

        // Marcação online ou offline
        $type = match ($this->field($line, 73, 1)) {
            '0' => 'Online',
            '1' => 'Offline',
            default => ''
        };

        return [
            'nsr' => $this->field($line, 1, 9), // Número Sequencial de Registro
            'dateTimeMark' => $this->dateField($line, 11, 24), // Data e hora da marcação de ponto.
            'cpf' => $this->field($line, 36, 11), // CPF do empregado.
            'createdAt' => $this->dateField($line, 47, 24), // Data e hora de gravação do registro.
            'collector' => $collector, //coletor da marcação
            'type' => $type, // Marcação online ou offline
            'hash' => $this->field($line, 74, 64), // Código hash.
        ];
    }
}
