<?php

namespace Lugsoft\AfdReader\Reader;

use Lugsoft\AfdReader\Exception\InvalidFileException;

class FileReader
{
    public function __construct(private string $filePath) {}

    /**
     * Carregar arquivo AFD
     *
     * @return \Generator
     */
    public function read(): \Generator
    {
        if (!file_exists($this->filePath)) {
            throw new InvalidFileException('Arquivo não encontrado');
        }

        $handle = fopen($this->filePath, 'r');

        if (!$handle) {
            throw new InvalidFileException('Erro ao abrir arquivo');
        }

        try {
            while (($line = fgets($handle)) !== false) {
                yield trim($line);
            }
        } finally {
            fclose($handle);
        }
    }
}
