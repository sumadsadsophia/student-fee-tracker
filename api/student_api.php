<?php
include '../config/db.php';

$student_id = $_GET['student_id'];

$sql = "SELECT f.fee_name, f.amount, sf.amount_paid, sf.status
        FROM student_fees sf
        JOIN fees f ON sf.fee_id = f.id
        WHERE sf.student_id = :id";

$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $student_id]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>