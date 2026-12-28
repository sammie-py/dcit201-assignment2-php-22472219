<?php
declare(strict_types=1);
// Samuel Opoku Acheampong | 22472219 | Question 4 

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Name' => 'Samuel Owusu', 'Course' => 'DCIT 201', 'Score' => 85],
    ['Name' => 'Nana Antwi', 'Course' => 'DCIT 201', 'Score' => 78],
    ['Name' => 'Precious Boateng', 'Course' => 'DCIT 201', 'Score' => 92],
    ['Name' => 'Nii Quaye', 'Course' => 'DCIT 201', 'Score' => 69]
];
$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

foreach ([$csv, $markdown] as $exporter) {
    echo strtoupper($exporter->getFileExtension()) . ' report:' . PHP_EOL;
    echo $exporter->export($rows);
    $path = saveReport($exporter, $rows, 'dcit201-lab-scores');
    echo 'Saved: output/' . basename($path) . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Lab Scores', '2026-12-28');
} catch (Error $e) {
    echo 'Cannot instantiate abstract class ReportExporter.' . PHP_EOL;
}
