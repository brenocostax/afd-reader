<?php

namespace Lugsoft\AfdReader\Parser;

class ParserFactory
{
    /**
     * Obter o tipo do registro
     *
     * - 1 - Cabeçalho.
     * - 2 - Inclusão ou alteração da identificação da empresa no REP
     * - 3 - Marcação de ponto para REP-C e REP-A
     * - 4 - Ajuste do relógio
     * - 5 - Inclusão, alteração ou exclusão de empregado no REP
     * - 6 - Eventos sensíveis do REP
     * - 7 - Marcação de ponto para REP-P
     * - 9 - Trailer
     * - 99 - Assinatura digital
     *
     * @param string $line
     * @return integer
     */
    public static function detectType(string $line): int
    {
        $nsr = trim(substr($line, 0, 9));

        if ($nsr === '999999999') {
            return 9;
        }

        if (!is_numeric($nsr)) {
            return 99;
        }

        return (int) trim(substr($line, 9, 1));
    }


    /**
     * Retorna a instância do parser correspondente ao tipo
     *
     * - 1 - Cabeçalho.
     * - 2 - Inclusão ou alteração da identificação da empresa no REP
     * - 3 - Marcação de ponto para REP-C e REP-A
     * - 4 - Ajuste do relógio
     * - 5 - Inclusão, alteração ou exclusão de empregado no REP
     * - 6 - Eventos sensíveis do REP
     * - 7 - Marcação de ponto para REP-P
     * - 9 - Trailer
     * - 99 - Assinatura digital
     *
     * @param integer $type
     * @return BaseParser
     */
    public static function make(int $type): BaseParser
    {
        return match ($type) {
            1 => new HeaderParser(),
            2 => new CompanyChangeParser(),
            3 => new MarkParser(),
            4 => new ClockAdjustmentParser(),
            5 => new EmployeeChangeParser(),
            6 => new SensitiveEventParser(),
            7 => new MarkRepPParser(),
            9 => new TrailerParser(),
            99 => new DigitalSignatureParser(),
        };
    }
}
