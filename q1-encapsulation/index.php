<?php
declare(strict_types=1);

    // Name: FREDERICK KWAKU BOADU | Student ID: 22487326 | Question 1: Encapsulation

require_once 'StudentRecord.php';

  $record = new StudentRecord("22487326", "Ama Mensah");
 
 echo "Student: {$record->getName()} (ID: {$record->studentId})\n";

 echo "Initial Average: {$record->getAverage()}\n\n";

         echo "== Adding Scores ==\n"; 

echo "Add DCIT 201 (84.5): " . ($record->addScore("DCIT 201", 84.5) ? "Success" : "Failed") . "\n";
echo "Add DCIT 203 (72.0): " . ($record->addScore("DCIT 203", 72.0) ? "Success" : "Failed") . "\n";
echo "Add MATH 223 (58.0): " . ($record->addScore("MATH 223", 58.0) ? "Success" : "Failed") . "\n";


    echo "\n== Invalid Additions (Should Fail) ==\n";

echo "Score > 100 (105): " . ($record->addScore("PHYS 201", 105.0) ? "Success" : "Failed") . "\n";
echo "Duplicate DCIT 201: " . ($record->addScore("DCIT 201", 90.0) ? "Success" : "Failed") . "\n";
echo "Bad course code 'dcit201': " . ($record->addScore("dcit201", 75.0) ? "Success" : "Failed") . "\n";

    echo "\n=== Summary & Grades ===\n";

echo "Courses Recorded: {$record->getCourseCount()}\n";
echo "Average Score: {$record->getAverage()}\n";
echo "DCIT 201 Grade: {$record->getGrade('DCIT 201')}\n";
echo "DCIT 203 Grade: {$record->getGrade('DCIT 203')}\n";
echo "MATH 223 Grade: {$record->getGrade('MATH 223')}\n";
echo "UNADDED 101 Grade: {$record->getGrade('UNADDED 101')}\n";

   echo "\n=== Encapsulation & Readonly Checks ===\n";
try {
    $record->setName("   ");

} catch (InvalidArgumentException $e) {

    echo "Caught empty name error: {$e->getMessage()}\n";
}

try {
    $scores = $record->scores;
} catch (Error $e) {
    echo "Caught private property access error: {$e->getMessage()}\n";
}

try {
    $record->studentId = "99999999";
} catch (Error $e) {
    echo "Caught readonly modification error: {$e->getMessage()}\n";
}
