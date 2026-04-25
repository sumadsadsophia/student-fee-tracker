<?php
include '../config/db.php';

$fee_id = $_GET['id'] ?? null;

if (!$fee_id) {
    die("Invalid request");
}

$stmt = $conn->prepare("DELETE FROM fees WHERE id = ?");
$stmt->execute([$fee_id]);

header("Location: ../treasurer_dashboard.php");
exit;
?>