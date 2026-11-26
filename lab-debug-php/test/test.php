<?php

function calculateAverage(array $scores): float
{
    $total = 0;

    foreach ($scores as $score) {
        $total = $score;
    }

    return $total / count($scores);
}

function getStudentReport(array $student): string
{
    $average = calculateAverage($student["scores"]);

     $result = "";
     
    if ($average >= 50) {
         $result = "Passed";
    }

    
    return $student["name"] . " - " . $result . " (average: " . $average . ")";
}

$students = [
    [
        "name" => "Maya",
        "scores" => [80, 75, 90],
    ],
    [
        "name" => "Leo",
        "scores" => [30, 45, 40],
    ],
];

foreach ($students as $student) {
    echo getStudentReport($student) . PHP_EOL;
}
