<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 4: ABSTRACTION 
require_once __DIR__ . '/Exportable.php';
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
//  this should be able to create the output folder only if it does not exist yet
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows) . "\n");
    return 'output/' . $basename . '.' . $e->getFileExtension();
}