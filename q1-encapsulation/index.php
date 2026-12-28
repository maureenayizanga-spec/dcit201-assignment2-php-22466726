// Name: Ayizanga Maureen Anuwe
// Student ID: 22466726
// Question 1: Encapsulation (Student Academic Record)
<?php
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $added): void
{
    echo $label . ': ' . ($added ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('12345678', 'Ama Mensah');
echo "Student: {$record->getName()} ({$record->studentId})" . PHP_EOL;
echo "Average with no scores: {$record->getAverage()}" . PHP_EOL;

show('DCIT 201, 85', $record->addScore('DCIT 201', 85));
show('MATH 122, 72.5', $record->addScore('MATH 122', 72.5));
show('STAT 111, 58', $record->addScore('STAT 111', 58));
show('DCIT 203, 105 (above 100)', $record->addScore('DCIT 203', 105));
show('DCIT 201, 90 (duplicate)', $record->addScore('DCIT 201', 90));
show('dcit201, 60 (bad format)', $record->addScore('dcit201', 60));

echo "Score for DCIT 201: {$record->getScore('DCIT 201')}" . PHP_EOL;
echo "Courses: {$record->getCourseCount()}" . PHP_EOL;
echo "Average: {$record->getAverage()}" . PHP_EOL;

foreach (['DCIT 201', 'MATH 122', 'STAT 111', 'UGRC 110'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}" . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}" . PHP_EOL;
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Access scores: {$e->getMessage()}" . PHP_EOL;
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo "Change ID: {$e->getMessage()}" . PHP_EOL;
}
