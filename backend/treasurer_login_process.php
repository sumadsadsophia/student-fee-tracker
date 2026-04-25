<?php 
include '../config/db.php';

$username = $_POST['username'];
$password = $_POST['password'];

// check account
$sql = "SELECT * FROM treasurers WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$username]);

$user = $stmt->fetch();

if ($user) {

    if (password_verify($password, $user['password'])) {
        session_start();

        $_SESSION['treasurer_id'] = $user['id'];
        $_SESSION['course_id'] = $user['course_id']; 

        header("Location: ../treasurer_dashboard.php");
        exit;

    } else {
        header("Location: ../treasurer_login.php?error=wrong");
        exit;
    }

} else {
    header("Location: ../treasurer_login.php?error=notfound");
    exit;
}
?>