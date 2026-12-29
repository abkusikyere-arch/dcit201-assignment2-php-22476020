<?php

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, string $value): void
{
    echo htmlspecialchars("$label : $value"). "<br>\n";
}

function tryAdd(StudentRecord $record, string $code, float $score): void
{
    $result = $record->addScore($code, $score)?'added': 'rejected';
    show("$code with $score", $result);
}

$record = new StudentRecord('12345678', 'John Doe');
show('Student', $record->getName().'(' .$record->studentId.')');

echo"<h3>Valid scores</h3>\n";
tryAdd($record, 'DCIT201', 85);
tryAdd($record, 'DCIT203', 72.5);
tryAdd($record, 'MATH223', 48);

echo"<h3>Invalid scores</h3>\n";
tryAdd($record, 'DCIT205', 105); 
tryAdd($record, 'DCIT201', 90); 
tryAdd($record, 'dcit201', -5); 

echo"<h3>Summary</h3>\n";
show('Courses', (string)$record->getCourseCount());
show('Average', (string)$record->getAverage());

foreach(['DCIT201', 'DCIT203', 'MATH223'] as $code){
    show("$code grade", $record->getGrade($code));
}

echo"<h3>Protection tests</h3>\n";

try{
    $record->setName = (' ');
}catch(InvalidArgumentExpection $e){
    show('Empty name', $e->getMessage());
}

try{
    print_r($record->scores);
}catch(Error $e){
    show('Access $scores', $e->getMessage());
}

try{
    $record->studentId = '11111111';    
}catch(Error $e){
    show('Change $studentId', $e->getMessage());
}