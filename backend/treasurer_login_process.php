<?php
session_start();
include '../config/db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare("
SELECT * FROM treasurers 
WHERE username = ? AND password = ?
");

$stmt->execute([$username, $password]);
$user = $stmt->fetch();

if ($user) {

    $_SESSION['treasurer_id'] = $user['id'];
    $_SESSION['course_id'] = $user['course_id'];

    header("Location: ../treasurer_dashboard.php");
    exit;

} else {
    header("Location: ../treasurer_login.php?error=1");
    exit;
}
?>