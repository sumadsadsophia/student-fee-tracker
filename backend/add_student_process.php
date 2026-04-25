<?php
include '../config/db.php';

$student_id = $_POST['student_id'];
$student_name = $_POST['student_name'];
$course_id = $_POST['course_id'];

$stmt = $conn->prepare("
    INSERT INTO students (student_id, student_name, course_id)
    VALUES (?, ?, ?)
");

if ($stmt->execute([$student_id, $student_name, $course_id])) {
    header("Location: ../add_student.php?success=1");
} else {
    header("Location: ../add_student.php?error=1");
}
?>