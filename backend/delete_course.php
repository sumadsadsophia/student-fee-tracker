<?php
include '../config/db.php';
$conn->prepare("DELETE FROM courses WHERE id=?")->execute([$_GET['id']]);
header("Location: ../courses.php");
?>