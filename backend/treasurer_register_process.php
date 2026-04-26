<?php
include '../config/db.php';

$username = $_POST['username'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];
$course_id = $_POST['course_id'];

if ($password !== $confirm_password) {
    header("Location: ../treasurer_register.php?error=match");
    exit;
}

/* CHECK EXISTING USER */
$stmt = $conn->prepare("SELECT * FROM treasurers WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->rowCount() > 0) {
    header("Location: ../treasurer_register.php?error=exists");
    exit;
}

/* INSERT USER */
$stmt = $conn->prepare("
INSERT INTO treasurers (username, password, course_id)
VALUES (?, ?, ?)
");

$stmt->execute([
    $username,
    $password,
    $course_id
]);

header("Location: ../treasurer_register.php?success=1");
exit;
?>