<?php
declare(strict_types=1);
// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 1: ENCAPSULATION

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22475540', '  Priscilla Efua Nkrumah  ');

echo "Student: {$record->getName()} ({$record->studentId})\n";
$added = $record->addScore('CBAS 210', 94.0);
echo 'Add CBAS 210 (94): ' . ($added ? 'JUST ADDED IT!' : 'Rejected, please') . "\n";
$added = $record->addScore('STAT 223', 84.0);
echo 'Add your STAT 223 (84): ' . ($added ? 'JUST ADDED IT!' : 'Rejected, please') . "\n";
$added = $record->addScore('POLI 223', 156.0);
echo 'Add your score > 100: ' . ($added ? 'JUST ADDED IT!' : 'Rejected, please') . "\n";
$added = $record->addScore('CBAS 210', 90.0);
echo 'Add a duplicate: ' . ($added ? 'JUST ADDED IT!' : 'Rejected, please') . "\n";
$added = $record->addScore('dcit203', 70.0);
echo 'Add a bad code: ' . ($added ? 'JUST ADDED IT!' : 'Rejected, please') . "\n";

echo 'Your count: ' . $record->getCourseCount() . "\n";
echo 'Your average score: ' . $record->getAverage() . "\n";
echo 'Here is your CBAS 210 grade: ' . $record->getGrade('CBAS 210') . "\n";
echo ' Here is your STAT 223 grade: ' . $record->getGrade('STAT 223') . "\n";
echo 'Missing course grade: ' . $record->getGrade('POLI 223') . "\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'There is an empty name error: ' . $e->getMessage() . "\n";
}
try {
    echo $record->scores['CBAS 210'];
} catch (Error $e) {
    echo 'There isan error with accessing the scores: ' . $e->getMessage() . "\n";
}
try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'There is a StudentId change error: ' . $e->getMessage() . "\n";
}