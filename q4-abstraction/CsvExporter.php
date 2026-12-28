<?php
declare(strict_types=1);
// Samuel Opoku Acheampong | 22472219 | Question 4 

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    private function csvLine(array $values): string
    {
        $fields = [];
        foreach ($values as $value) {
            $field = (string) $value;
            if (strpbrk($field, ",\"\r\n") !== false) {
                $field = '"' . str_replace('"', '""', $field) . '"';
            }
            $fields[] = $field;
        }
        return implode(',', $fields);
    }

    protected function formatHeader(array $columns): string
    {
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->csvLine($row);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
