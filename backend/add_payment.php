<?php
include '../config/db.php';

/* INPUTS */
$student_pk = $_POST['student_pk'];
$student_id = $_POST['student_id'];
$fee_id = $_POST['fee_id'];
$amount = $_POST['amount_paid'];

/* =========================
   GET FEE AMOUNT
========================= */
$stmt = $conn->prepare("SELECT amount FROM fees WHERE id = ?");
$stmt->execute([$fee_id]);
$fee = $stmt->fetch();

if (!$fee) {
    die("Fee not found");
}

$fee_amount = $fee['amount'];

/* =========================
   GET TOTAL PAID
========================= */
$stmt = $conn->prepare("
SELECT SUM(amount_paid) as total_paid
FROM payments
WHERE student_id = ? AND fee_id = ?
");
$stmt->execute([$student_id, $fee_id]);

$data = $stmt->fetch();
$total_paid = $data['total_paid'] ?? 0;

/* =========================
   COMPUTE REMAINING
========================= */
$remaining = $fee_amount - $total_paid;

/* =========================
   VALIDATION (BLOCK OVERPAY)
========================= */
if ($amount > $remaining) {
    header("Location: ../student_details.php?id=$student_pk&error=exceed");
    exit;
}

/* =========================
   INSERT PAYMENT
========================= */
$stmt = $conn->prepare("
INSERT INTO payments (student_id, fee_id, amount_paid)
VALUES (?, ?, ?)
");

$stmt->execute([$student_id, $fee_id, $amount]);

/* REDIRECT BACK */
header("Location: ../student_details.php?id=$student_pk&success=1");
?>