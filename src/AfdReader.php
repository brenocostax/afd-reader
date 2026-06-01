<?php

namespace Lugsoft\AfdReader;

use Lugsoft\AfdReader\Reader\FileReader;
use Lugsoft\AfdReader\Parser\ParserFactory;

class AfdReader
{
    private string $filePath;
    private ?array $data = null;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }

    /**
     * Obter todos os registros AFD
     *
     * @return array
     */
    public function getAll(): array
    {
        if ($this->data !== null) {
            return $this->data;
        }

        $reader = new FileReader($this->filePath);

        $data = [];

        foreach ($reader->read() as $line) {
            $type = ParserFactory::detectType($line);

            $parser = ParserFactory::make($type);

            $parsed = $parser->parse($line);

            switch ($type) {
                case 1:
                    $data['header'] = $parsed;
                    break;
                case 2:
                    $data['companyChanges'][] = $parsed;
                    break;
                case 3:
                    $data['marks'][] = $parsed;
                    break;
                case 4:
                    $data['clockAdjustments'][] = $parsed;
                    break;
                case 5:
                    $data['employeeChanges'][] = $parsed;
                    break;
                case 6:
                    $data['sensitiveEvents'][] = $parsed;
                    break;
                case 7:
                    $data['marksRepP'][] = $parsed;
                    break;
                case 9:
                    $data['trailer'] = $parsed;
                    break;
                case 99:
                    $data['digitalSignature'] = $parsed;
                    break;
            }
        }

        return $this->data = $data;
    }


    /**
     * Obter registros de um tipo específico
     *
     * @param int $type Tipo de registro
     * @return array
     */
    public function getType(int $type): array
    {
        $all = $this->getAll();

        $map = [
            1 => 'header',
            2 => 'companyChanges',
            3 => 'marks',
            4 => 'clockAdjustments',
            5 => 'employeeChanges',
            6 => 'sensitiveEvents',
            7 => 'marksRepP',
            9 => 'trailer',
            99 => 'digitalSignature'
        ];

        return $all[$map[$type] ?? ''] ?? [];
    }

    /**
     * Retorna os registros de marcação de ponto (tipo 3)
     *
     * Filtros disponíveis:
     * - cpf: CPF do funcionário
     * - startDate: Data inicial no formato Y-m-d
     * - endDate: Data final no formato Y-m-d
     * - displayName: Define true para incluir o nome do funcionário
     *
     * @param array{
     *     cpf?: string,
     *     startDate?: string,
     *     endDate?: string,
     *     displayName?: bool
     * } $filters
     *
     * @return array
     */
    public function getMarks(array $filters = []): array
    {
        $data = $this->getAll();

        $marks = $data['marks'] ?? [];
        $employees = [];

        // filtro exibir nome funcionário
        if (($filters['displayName'] ?? false) === true) {
            $employees = $this->getEmployees();
        }

        $result = [];

        foreach ($marks as $mark) {

            // Filtro CPF
            if (isset($filters['cpf']) && $mark['cpf'] !== $filters['cpf']) {
                continue;
            }

            // Filtro data entre datas
            $date = substr($mark['dateTimeMark'], 0, 10);
            if (isset($filters['startDate']) && $date < $filters['startDate']) {
                continue;
            }
            if (isset($filters['endDate']) && $date > $filters['endDate']) {
                continue;
            }

            // Adiciona nome funcionário
            if (($filters['displayName'] ?? false) === true) {
                $mark['name'] = $employees[$mark['cpf']]['name'] ?? null;
            }

            $result[] = $mark;
        }

        usort(
            $result,
            fn($a, $b) =>
            strcmp($a['dateTimeMark'], $b['dateTimeMark'])
        );

        return $result;
    }


    /**
     * Retorna lista de funcionários indexada pelo CPF.
     *
     * @return array
     */
    public function getEmployees(): array
    {
        $employees = [];
        foreach ($this->getAll()['employeeChanges'] ?? [] as $employee) {
            $employees[$employee['cpf']] = [
                'name' => $employee['name'],
                'cpf' => $employee['cpf'],
                'active' => $employee['action'] !== 'DELETE',
                'createdAt' => $employee['createdAt']
            ];
        }
        return $employees;
    }


    /**
     * Retorna as marcações agrupadas por data, entradas e saídas,
     *
     * @param array $filters Filtros opcionais do método getMarks()
     *
     * @return array
     */
    public function getAttendance(array $filters = []): array
    {
        $filters['displayName'] = $filters['displayName'] ?? true;

        $marks = $this->getMarks($filters);

        $grouped = [];

        foreach ($marks as $mark) {

            $cpf  = $mark['cpf'];
            $date = substr($mark['dateTimeMark'], 0, 10);
            $time = substr($mark['dateTimeMark'], 11, 8);

            $key = $cpf . '_' . $date;

            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'cpf' => $cpf,
                    'name' => $mark['name'] ?? null,
                    'date' => $date,
                    'marks' => [],
                    'workedSeconds' => 0,
                    'workedTime' => '00:00:00',
                ];
            }

            $pairs = &$grouped[$key]['marks'];
            $lastIndex = count($pairs) - 1;

            // entrada - saída
            if ($lastIndex >= 0 && count($pairs[$lastIndex]) === 1) {

                $pairs[$lastIndex][] = $time;

                $entry = $pairs[$lastIndex][0];
                $exit  = $pairs[$lastIndex][1];

                $seconds = strtotime($exit) - strtotime($entry);

                if ($seconds > 0) {
                    $grouped[$key]['workedSeconds'] += $seconds;
                }
            } else {
                $pairs[] = [$time];
            }

            $grouped[$key]['workedTime'] = gmdate(
                'H:i:s',
                $grouped[$key]['workedSeconds']
            );
        }

        return array_values($grouped);
    }
}
