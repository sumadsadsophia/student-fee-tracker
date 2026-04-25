<?php
session_start();
include 'config/db.php';

$course_id = $_SESSION['course_id'];

$stmt = $conn->prepare("
SELECT * FROM fees WHERE course_id = ?
");
$stmt->execute([$course_id]);

$fees = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Remove Fee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #74ebd5, #acb6e5);
    font-family: Arial;
}

.container-box {
    max-width: 700px;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}
</style>
</head>

<body>

<div class="container-box">

    <h4>Remove Fee</h4>

    <table class="table table-bordered text-center">

        <thead>
            <tr>
                <th>Fee Name</th>
                <th>Amount</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach ($fees as $fee): ?>

            <tr>
                <td><?= $fee['fee_name'] ?></td>
                <td>₱<?= number_format($fee['amount'], 2) ?></td>

                <td>
                    <a href="backend/delete_fee.php?id=<?= $fee['id'] ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Delete this fee?')">
                    Delete
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

    <a href="treasurer_dashboard.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>