<?php

namespace Lugsoft\AfdReader\Parser;

/**
 * Parser Cabeçalho - Tipo 1
 */
class HeaderParser extends BaseParser
{
    public function parse(string $line): array
    {
        /*
            - Número de fabricação, no caso de REP-C;
            - Número do processo do último acordo ou convenção coletiva depositado, no caso de REP-A (caso não haja, informar "99999999999999999");
            - Número de registro no INPI, no caso de REP-P.
        */
        $repNumber = $this->field($line, 190, 17);

        return [
            'company' => [
                'name' => $this->nameField($line, 40, 150), // Razão social ou nome do empregador.
                'cpfOrCnpj' => $this->field($line, 12, 14), // CNPJ ou CPF do empregador.
                'cnoOrCaepf' => $this->field($line, 26, 14), // CNO (Cadastro Nacional de Obras) ou CAEPF (Cadastro de Atividade Econômica da Pessoa Física), quando existir.
            ],
            'manufacturer' => [
                'repModel' => $this->field($line, 269, 30), // Modelo, no caso de REP-C.
                'repNumber' => $repNumber,
                'cpfOrCnpj' => $this->field($line, 255, 14),  // CNPJ ou CPF do fabricante ou desenvolvedor do REP.
                'layoutVersion' => $this->field($line, 251, 3), // Versão do leiaute do AFD.
            ],
            'createdAt' => $this->dateField($line, 207, 10), // Data inicial dos registros no arquivo.
            'updatedAt' => $this->dateField($line, 217, 10), // Data final dos registros no arquivo.
            'dateTimeGeneration' => $this->dateField($line, 227, 24),  // Data e hora da geração do arquivo.
            'rc16' => $this->field($line, 299, 4), // RC-16 do registro (representação hexadecimal sem o "0x").
        ];
    }
}
