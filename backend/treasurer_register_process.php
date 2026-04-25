<?php
include '../config/db.php';

$username = $_POST['username'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];
$course_id = $_POST['course_id'];

// validation
if ($password !== $confirm) {
    header("Location: ../treasurer_register.php?error=match");
    exit;
}

// check duplicate username
$stmt = $conn->prepare("SELECT * FROM treasurers WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->rowCount() > 0) {
    header("Location: ../treasurer_register.php?error=exists");
    exit;
}

// hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// insert with course_id
$stmt = $conn->prepare("SELECT * FROM treasurers WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->rowCount() > 0) {
    header("Location: ../treasurer_register.php?error=exists");
    exit;
}
 else {
    header("Location: ../treasurer_register.php?error=failed");
    exit;
}
?>