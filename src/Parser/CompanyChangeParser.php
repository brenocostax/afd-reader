<?php

namespace Lugsoft\AfdReader\Parser;

/**
 * Parser Inclusão ou alteração da identificação da empresa no REP - Tipo 2
 */
class CompanyChangeParser extends BaseParser
{
    public function parse(string $line): array
    {
        return [
            'nsr' => $this->field($line, 1, 9), // // Número Sequencial de Registro
            'createdAt' => $this->dateField($line, 11, 24), // Data e hora da geração do arquivo.
            'CompanyCpf' => $this->field($line, 35, 14), // CPF do responsável pela inclusão ou alteração.
            'cpfOrCnpj' => $this->field($line, 50, 14), // CNPJ ou CPF do empregador.
            'cnoOrCaepf' => $this->field($line, 64, 14), // CNO (Cadastro Nacional de Obras) ou CAEPF (Cadastro de Atividade Econômica da Pessoa Física), quando existir.
            'companyName' => $this->nameField($line, 78, 150), // Razão social ou nome do empregador.
            'address' => $this->nameField($line, 228, 100),  // Local de prestação de serviços.
            'rc16' => $this->field($line, 328, 4), // RC-16 do registro (representação hexadecimal sem o "0x").
        ];
    }
}
