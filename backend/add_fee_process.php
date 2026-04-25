<?php
include '../config/db.php';

$course_id = $_POST['course_id'];
$fee_name = $_POST['fee_name'];
$amount = $_POST['amount'];

$stmt = $conn->prepare("
INSERT INTO fees (fee_name, amount, course_id, deadline)
VALUES (?, ?, ?, ?)
");

$stmt->execute([
    $_POST['fee_name'],
    $_POST['amount'],
    $_SESSION['course_id'],
    $_POST['deadline']
]);

header("Location: ../add_fee.php?success=1");
?>