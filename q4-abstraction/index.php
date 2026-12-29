<?php
declare(strict_types=1);

// Ernest Frimpong Junior
// 22474231
// Question 4: Abstraction Test

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = 'output';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $filePath = $folder . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($filePath, $e->export($rows) . PHP_EOL);

    return $filePath;
}

echo "=== Q4: Lab Report Exporters Test ===" . PHP_EOL . PHP_EOL;

$scores = [
    ['Student ID' => '22474231', 'Name' => 'Ernest Frimpong', 'Lab Score' => 88],
    ['Student ID' => '22471045', 'Name' => 'Ama Mensah', 'Lab Score' => 76],
    ['Student ID' => '22473390', 'Name' => 'Kojo Boateng', 'Lab Score' => 92],
];

$today = '2026-12-28';
$csvExporter = new CsvExporter('DCIT 201 Lab Scores', $today);
$mdExporter = new MarkdownExporter('DCIT 201 Lab Scores', $today);

echo "--- CSV Export ---" . PHP_EOL;
echo $csvExporter->export($scores) . PHP_EOL . PHP_EOL;

echo "--- Markdown Export ---" . PHP_EOL;
echo $mdExporter->export($scores) . PHP_EOL . PHP_EOL;

$csvPath = saveReport($csvExporter, $scores, 'lab_scores');
$mdPath = saveReport($mdExporter, $scores, 'lab_scores');

echo "Saved CSV to: " . $csvPath . PHP_EOL;
echo "Saved Markdown to: " . $mdPath . PHP_EOL . PHP_EOL;

echo "--- Abstract Class Instantiation Test ---" . PHP_EOL;
try {
    $bad = new ReportExporter('Test', $today);
} catch (Error $e) {
    echo "Blocked as expected: " . $e->getMessage() . PHP_EOL;
}