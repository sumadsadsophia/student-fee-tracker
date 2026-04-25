<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['treasurer_id'])) {
    header("Location: treasurer_login.php");
    exit;
}

$course_id = $_SESSION['course_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Fee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #74ebd5, #acb6e5);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial;
}

.card-box {
    width: 380px;
    padding: 30px;
    border-radius: 16px;
    background: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.btn-save {
    width: 100%;
    background: #198754;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 10px;
}

.btn-back {
    width: 100%;
    margin-top: 10px;
    background: #f1f3f5;
    border: none;
    padding: 10px;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="card-box">

    <h4>Add Fee</h4>

    <form method="POST" action="backend/add_fee_process.php">

        <input type="hidden" name="course_id" value="<?= $course_id ?>">

        <input type="text" name="fee_name" class="form-control mb-2" placeholder="Fee Name" required>

        <input type="number" name="amount" class="form-control mb-2" placeholder="Amount" required>

        <input type="date" name="deadline" class="form-control mb-3" required>

        <button class="btn-save">Save Fee</button>

    </form>

    <a href="treasurer_dashboard.php">
        <button class="btn-back">Back</button>
    </a>

</div>

</body>
</html>