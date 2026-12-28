<?php
declare(strict_types=1);


// Samuel Opoku Acheampong | 22472219 | Question 1 


require_once __DIR__ . '/StudentRecord.php';

$samuel = new StudentRecord('22472219', '  Samuel Opoku Acheampong  ');
echo 'Student: ' . $samuel->getName() . ' | ID: ' . $samuel->studentId . PHP_EOL;
printf("Average before adding scores: %.2f\n", $samuel->getAverage());

echo 'DCIT 201 (85): ' . ($samuel->addScore('DCIT 201', 85) ? 'true' : 'false') . PHP_EOL;
echo 'MATH 223 (76): ' . ($samuel->addScore('MATH 223', 76) ? 'true' : 'false') . PHP_EOL;
echo 'CBAS 210 (68): ' . ($samuel->addScore('CBAS 210', 68) ? 'true' : 'false') . PHP_EOL;
echo 'Score above 100: ' . ($samuel->addScore('UGRC 150', 105) ? 'true' : 'false') . PHP_EOL;
echo 'Negative score: ' . ($samuel->addScore('UGRC 150', -5) ? 'true' : 'false') . PHP_EOL;
echo 'Duplicate DCIT 201: ' . ($samuel->addScore('DCIT 201', 90) ? 'true' : 'false') . PHP_EOL;
echo 'Bad course code: ' . ($samuel->addScore('dcit201', 70) ? 'true' : 'false') . PHP_EOL;

printf("DCIT 201 score: %.2f\n", $samuel->getScore('DCIT 201'));
echo 'Course count: ' . $samuel->getCourseCount() . PHP_EOL;
printf("Average: %.2f\n", $samuel->getAverage());
foreach (['DCIT 201', 'MATH 223', 'CBAS 210', 'UGRC 150'] as $courseCode) {
    echo $courseCode . ' grade: ' . $samuel->getGrade($courseCode) . PHP_EOL;
}

$barbara = new StudentRecord('12345678', 'Barbara Bondzewa Turkson');
foreach ([100, 80, 79, 75, 74, 70, 69, 65, 64, 60, 59, 55, 54, 50, 49, 45, 44, 0] as $i => $score) {
    $code = sprintf('TEST %03d', $i + 1);
    $barbara->addScore($code, $score);
    echo $score . ' -> ' . $barbara->getGrade($code) . PHP_EOL;
}

try {
    new StudentRecord('2247221', 'Nana Antwi');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}
try {
    $samuel->setName('   ');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}
try {
    echo count($samuel->scores);
} catch (Error $e) {
    echo 'Private scores cannot be accessed from outside.' . PHP_EOL;
}
try {
    $samuel->studentId = '12345678';
} catch (Error $e) {
    echo 'Readonly student ID cannot be changed.' . PHP_EOL;
}
