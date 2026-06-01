<?php

namespace Lugsoft\AfdReader\Parser;

/**
 * Parser inclusão, alteração ou exclusão de empregado no REP - Tipo 5
 */
class EmployeeChangeParser extends BaseParser
{
    public function parse(string $line): array
    {
        // Tipo de operação:
        $action = match ($this->field($line, 35, 1)) {
            'I' => 'INSERT',
            'A' => 'UPDATE',
            'E' => 'DELETE',
            default => ''
        };

        return [
            'nsr' => $this->field($line, 1, 9), // Número Sequencial de Registro
            'createdAt' => $this->dateField($line, 11, 24), // Data e hora da gravação do registro.
            'action' => $action, // Tipo de operação:
            'cpf' => $this->field($line, 37, 11), // CPF do empregado.
            'name' => $this->nameField($line, 48, 52), // Nome do empregado.
            'CompanyCpf' => $this->field($line, 104, 11), // CPF do responsável pela inclusão ou alteração.
            'rc16' => $this->field($line, 115, 4), // RC-16 do registro (representação hexadecimal sem o "0x").
        ];
    }
}
