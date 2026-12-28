<?php
// Name: PAOLO BUABENG ARHIN
// Student ID: 22460593
// Question 1

declare(strict_types=1);

require_once __DIR__ . "/StudentRecord.php";

function show(bool $result): string
{
    return $result ? "true" : "false";
}

$record = new StudentRecord("22460593", "  Ama Mensah  ");
echo "Student: " . $record->getName() . " (" . $record->studentId . ")\n";
echo "Average with no scores: " . $record->getAverage() . "\n";

echo "Add DCIT 201, 85: " . show($record->addScore("DCIT 201", 85)) . "\n";
echo "Add DCIT 203, 72.5: " . show($record->addScore("DCIT 203", 72.5)) . "\n";
echo "Add MATH 223, 44: " . show($record->addScore("MATH 223", 44)) . "\n";
echo "Add DCIT 205, 105: " . show($record->addScore("DCIT 205", 105)) . "\n";
echo "Add DCIT 201 again: " . show($record->addScore("DCIT 201", 60)) . "\n";
echo "Add dcit201: " . show($record->addScore("dcit201", 60)) . "\n";

echo "Courses: " . $record->getCourseCount() . "\n";
echo "Score for DCIT 201: " . $record->getScore("DCIT 201") . "\n";
echo "Average: " . $record->getAverage() . "\n";

foreach (["DCIT 201", "DCIT 203", "MATH 223", "DCIT 205"] as $course) {
    echo "Grade for $course: " . $record->getGrade($course) . "\n";
}

try {
    new StudentRecord("123", "Kofi");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}
