<?php
$studentGrades = [
    "John" => [85, 90, 78],
    "Jane" => [88, 92, 95],
    "Doe" => [70, 75, 80],
    "Alice" => [100, 95, 90]
];

print_r($studentGrades);

function calculateAverage($studentGrades, $student) {
      

    // Check if the student exists in the grades array
    if (!array_key_exists($student, $studentGrades)) {
        return "Student not found.";
    }

    // Get the grades for the specific student
    $grades = $studentGrades[$student];

    // Check if the grades array is not empty
    if (count($grades) === 0) {
        return 0; // Return 0 if no grades are provided
    }
// Calculate the sum of grades
    $sum = array_sum($grades);

    // Calculate the average
    $average = $sum / count($grades);

   
}
$student = "Alice"; // Specify the student
$averageGrade = calculateAverage($studentGrades, $student);
echo "The average grade for $student is: " . $averageGrade;






?>