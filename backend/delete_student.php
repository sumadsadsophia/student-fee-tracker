<?php
include '../config/db.php';
$conn->prepare("DELETE FROM students WHERE id=?")->execute([$_GET['id']]);
header("Location: ../students.php");
?>