<?php
declare(strict_types=1);

// Ernest Frimpong Junior
// 22474231
// Question 4: Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title . PHP_EOL . PHP_EOL;
        $headerRow = '| ' . implode(' | ', $columns) . ' |' . PHP_EOL;
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $heading . $headerRow . $separator;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}