<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 4: ABSTRACTION 
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';
// Adding just three student scores
$rows = [
    ['Student' => 'Eunice Bekoe', 'Course' => 'DCIT 203', 'Score' => 98],
    ['Student' => 'Kofi Lord Amoako', 'Course' => 'DCIT 201', 'Score' => 74],
    ['Student' => 'Esi Owusu Bempah', 'Course' => 'DCIT 207', 'Score' => 92],
];

$csv = new CsvExporter('Lab Scores', '2026-12-29');
echo "//// CSV ////\n";
echo $csv->export($rows) . "\n\n";
$csvPath = saveReport($csv, $rows, 'lab-scores');
echo "It has been saved: {$csvPath}\n\n";

$md = new MarkdownExporter('Lab Scores', '2026-12-29');
echo "//// Markdown ////\n";
echo $md->export($rows) . "\n\n";
$mdPath = saveReport($md, $rows, 'lab-scores');
echo "Saved: {$mdPath}\n\n";

// nb: i have to show that ReportExporter cannot be instantiated directly
try {
    new ReportExporter('Test', '2026-12-29');
} catch (Error $e) {
    echo "You cannot instantiate ReportExporter(FAILED): " . $e->getMessage() . "\n";
}