<?php
include '../config/db.php';

header('Content-Type: application/json');

$student_id = $_POST['student_id'] ?? '';

$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$student_id]);

$student = $stmt->fetch();

if ($student) {
    echo json_encode([
        "status" => "success",
        "id" => $student['id']
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Student ID not found"
    ]);
}
?>