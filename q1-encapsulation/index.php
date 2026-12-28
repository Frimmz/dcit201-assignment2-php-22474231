<?php
declare(strict_types=1);

// Ernest Frimpong Junior
// 22474231
//Question 1 : EncapsulationTest

require_once 'StudentRecord.php';

echo "=== Q1: StudentRecord Test ===" .PHP_EOL . PHP_EOL;


//Student Records
$student = new StudentRecord('22474231', 'Ernest Frimpong Junior');
echo "Student ID: " . $student->studentId . PHP_EOL;
echo "Name: " . $student->getName() . PHP_EOL . PHP_EOL;

//Valid Scores
echo "--- Adding Valid Scores ---" .PHP_EOL;
if ($student->addscore('DCIT 201', 84.5)) {
    echo "Add DCIT 201 (84.5): Success" .PHP_EOL;
}else {
    echo "Add DCIT 201 (84.5): Failed" . PHP_EOL;
}

if ($student->addscore('MATH 223', 76.0)) {
    echo "Add MATH 223 (76.0): Success" .PHP_EOL;
}else {
    echo "Add MATH 223 (76.0): Failed" .PHP_EOL;
}

if ($student->addscore('CBAS 210', 64.0)) {
    echo "Add CBAS 210 (64.0): Success" .PHP_EOL;
}else {
    echo "Add CBAS 210 (64.0.0): Failed" .PHP_EOL;
}
echo PHP_EOL;


//Testing InvalidScores
// Scores above 100
echo "--- Testing Ivalid Additions ---" .PHP_EOL;
if ($student->addScore('DCIT 203', 102.0)) {
    echo "Add DCIT 203 (102.0 - above 100): Success" .PHP_EOL;
}else {
    echo "Add DCIT 203 (102.0 - above 100): Rejected" .PHP_EOL;
}

//Duplicate
if ($student->addScore('DCIT 201', 88.0)) {
    echo "Add DCIT 201 (88.0 - duplicate): Success" .PHP_EOL;
}else {
    echo "Add DCIT 201 (88.0 - duplicate): Rejected" .PHP_EOL;
}

//Bad Formatting
if ($student->addScore('dcit 201', 85.0)) {
    echo "Add dcit 201 (85.0 - bad format): Success" .PHP_EOL;
}else {
    echo "Add dcit 201 (85.0 - bad format): Rejected" .PHP_EOL;
}
echo PHP_EOL;


//Printing count, avarage and grades
echo "--- Summary And Grades ---" .PHP_EOL;
echo "Course count: " . $student->getCourseCount() .PHP_EOL;
echo "Average score: " . $student->getAverage() .PHP_EOL;
echo "DCIT 201 Grade: " . $student->getGrade('DCIT 201') .PHP_EOL;
echo "MATH 223 Grade: " . $student->getGrade('MATH 223') .PHP_EOL;
echo "CBAS 210 Grade: " . $student->getGrade('CBAS 210') .PHP_EOL;
echo "DCIT 209 Grade (not added): " . $student->getGrade('DCIT 209') .PHP_EOL . PHP_EOL;


//Try and Catch tests
echo "--- Exception Tests ---" .PHP_EOL;

//Empty Name
try {
    $student->setName('  ');
} catch (InvalidArgumentException $e) {
    echo "Empty name caught: " . $e->getMessage() . PHP_EOL;
}

//Directly Trying to access private scores
try {
    $hack = $student->scores;
} catch(Error $e) { 
    echo "Direct \$scores access caught: " . $e->getMessage() .PHP_EOL;   
}

//Changing readonly $studentId 
try {
    $student->studentId = '99999999';
} catch (Error $e) {
    echo "Modifying \$studentId caught: " . $e->getMessage() .PHP_EOL;
}





