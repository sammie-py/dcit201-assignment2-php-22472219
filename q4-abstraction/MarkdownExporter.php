<?php
declare(strict_types=1);
// Samuel Opoku Acheampong | 22472219 | Question 4 

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    private function tableLine(array $values): string
    {
        $cells = [];
        foreach ($values as $value) {
            $cells[] = str_replace('|', '\\|', (string) $value);
        }
        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatHeader(array $columns): string
    {
        if ($columns === []) {
            return '# ' . $this->title . "\n";
        }
        return '# ' . $this->title . "\n\n"
            . $this->tableLine($columns) . "\n"
            . $this->tableLine(array_fill(0, count($columns), '---'));
    }

    protected function formatRow(array $row): string
    {
        return $this->tableLine($row);
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
