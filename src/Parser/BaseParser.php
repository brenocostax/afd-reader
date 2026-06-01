<?php

namespace Lugsoft\AfdReader\Parser;

abstract class BaseParser
{

    /**
     * Obter campo AFD
     *
     * @param string $line
     * @param integer $offset
     * @param integer $length
     * @return string
     */
    protected function field(string $line, int $offset, int $length): string
    {
        $string = trim(substr($line, $offset - 1, $length));
        return $string;
    }

    /**
     * obter campo string AFD ISO-8859-1 to UTF-8
     *
     * @param string $line
     * @param integer $offset
     * @param integer $length
     * @return string
     */
    protected function nameField(string $line, int $offset, int $length): string
    {
        $string = $this->field($line,  $offset, $length);
        $string = mb_convert_encoding($string, 'UTF-8', 'ISO-8859-1');
        return $string;
    }


    /**
     * obter campo data e hora AFD
     *
     * @param string $line
     * @param integer $offset
     * @param integer $length
     * @return string
     */
    protected function dateField(string $line, int $offset, int $length): string
    {
        $field = $this->field($line, $offset, $length);
        return str_replace('T', ' ', substr($field, 0, 19));
    }

    /**
     * Processa uma linha do arquivo AFD e retorna
     *
     * Este método deve ser implementado pelas classes filhas
     *
     * @param string $line
     * @return mixed
     */
    abstract public function parse(string $line): mixed;
}
