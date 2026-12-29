<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 4: ABSTRACTION 

require_once __DIR__ . '/ReportExporter.php';
// so i cam export the rows as a  markdown heading plus a table
class MarkdownExporter extends ReportExporter
{
public function getFileExtension(): string
    {
        return 'md';
    }
protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $divider = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

    return '# ' . $this->title . "\n\n" . $header . "\n" . $divider;
    }
protected function formatRow(array $row): string
    {
    return '| ' . implode(' | ', array_values($row)) . ' |';
    }
}