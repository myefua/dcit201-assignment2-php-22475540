<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 4: ABSTRACTION 

require_once __DIR__ . '/ReportExporter.php';
// this should export rows as values separated by a comma
class CsvExporter extends ReportExporter
{
 public function getFileExtension(): string
    {
    return 'csv';
    }
 protected function formatHeader(array $columns): string
    {
    return implode(',', $columns);
    }
 protected function formatRow(array $row): string
    {
     return implode(',', array_values($row));
    }
}