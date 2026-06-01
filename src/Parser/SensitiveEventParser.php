<?php

namespace Lugsoft\AfdReader\Parser;

/**
 * Parser Eventos sensíveis do REP - tipo 6
 */
class SensitiveEventParser extends BaseParser
{
    public function parse(string $line): array
    {
        $type = $this->field($line, 35, 2);

        // Tipo de evento
        $event = match ($type) {
            '01' => 'Abertura do REP',
            '02' => 'Retorno de energia',
            '03' => 'Introdução memória externa',
            '04' => 'Retirada memória externa',
            '05' => 'Relação instantânea',
            '06' => 'Erro impressão',
            '07' => 'Disponibilidade serviço',
            '08' => 'Indisponibilidade serviço',
            default => ''
        };

        return [
            'nsr' => $this->field($line, 1, 9), // Número Sequencial de Registro
            'createdAt' => $this->dateField($line, 11, 24),  // Data e hora da gravação do registro.
            'eventType' => $type, // Tipo de evento
            'event' => $event, // Mensagem do evento
        ];
    }
}
