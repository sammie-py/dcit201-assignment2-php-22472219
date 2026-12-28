<?php
declare(strict_types=1);
// Samuel Opoku Acheampong | 22472219 | Question 4 

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return 'Records: ' . $count . ' | ' . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = $rows === [] ? [] : array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $orderedRow = [];
            foreach ($columns as $column) {
                $orderedRow[$column] = $row[$column] ?? '';
            }
            $lines[] = $this->formatRow($orderedRow);
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines) . "\n";
    }
}
