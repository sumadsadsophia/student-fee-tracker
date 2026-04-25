<?php
include 'config/db.php';

$student_pk = $_GET['id'] ?? null;

if (!$student_pk) {
    die("Invalid request");
}

/* GET STUDENT INFO */
$stmt = $conn->prepare("
SELECT s.*, c.course_name
FROM students s
LEFT JOIN courses c ON s.course_id = c.course_id
WHERE s.id = ?
");
$stmt->execute([$student_pk]);

$student = $stmt->fetch();

if (!$student) {
    die("Student not found");
}

$student_id = $student['student_id'];
$course_id = $student['course_id'];

/* GET FEES */
$stmt = $conn->prepare("SELECT * FROM fees WHERE course_id = ?");
$stmt->execute([$course_id]);
$fees = $stmt->fetchAll();

/* TOTALS (IMPORTANT FIX) */
$total_paid = 0;
$total_fees = 0;

foreach ($fees as $fee) {

    $stmt = $conn->prepare("
        SELECT SUM(amount_paid) as paid
        FROM payments
        WHERE student_id = ? AND fee_id = ?
    ");
    $stmt->execute([$student_id, $fee['id']]);
    $p = $stmt->fetch();

    $paid = $p['paid'] ?? 0;

    $total_paid += $paid;
    $total_fees += $fee['amount'];
}

$total_balance = $total_fees - $total_paid;
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(120deg, #74ebd5, #acb6e5);
    font-family: Arial;
}

.wrapper{
    max-width: 950px;
    margin: 40px auto;
}

.card-box{
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    padding: 20px;
    margin-bottom: 20px;
}

/* SUMMARY CARDS */
.summary-card{
    border-radius: 12px;
    padding: 15px;
    color: white;
}

/* BADGES */
.badge-paid,
.badge-partial,
.badge-unpaid,
.badge-overdue {
    color: white;
    padding: 6px 10px;
    border-radius: 8px;
    font-size: 12px;
}

.badge-paid { background:#20c997; }
.badge-partial { background:#f59f00; }
.badge-unpaid { background:#fa5252; }
.badge-overdue { background:#c92a2a; }

/* PROGRESS */
.progress{
    height:6px;
    margin-top:5px;
}

/* LOGOUT */
.logout-btn {
    margin-top: 10px;
}
</style>
</head>

<body>

<div class="wrapper">

<!-- STUDENT INFO -->
<div class="card-box">
    <h4 class="mb-1"><?= $student['student_name'] ?></h4>
    <div class="text-muted">Student ID: <?= $student['student_id'] ?></div>
    <div class="text-muted">Course: <?= $student['course_name'] ?></div>
</div>

<!-- SUMMARY (NEW CLEAN UI) -->
<div class="row mb-3">

    <div class="col-md-4">
        <div class="summary-card bg-primary">
            <small>Total Fees</small>
            <h5>₱<?= number_format($total_fees,2) ?></h5>
        </div>
    </div>

    <div class="col-md-4">
        <div class="summary-card bg-success">
            <small>Total Paid</small>
            <h5>₱<?= number_format($total_paid,2) ?></h5>
        </div>
    </div>

    <div class="col-md-4">
        <div class="summary-card bg-danger">
            <small>Remaining Balance</small>
            <h5>₱<?= number_format($total_balance,2) ?></h5>
        </div>
    </div>

</div>

<!-- FEES TABLE -->
<div class="card-box">

    <h5 class="mb-3">My Fees</h5>

    <table class="table">

        <thead>
            <tr>
                <th>Fee</th>
                <th>Amount</th>
                <th>Deadline</th>
                <th>Paid</th>
                <th>Balance</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach ($fees as $fee):

            $stmt = $conn->prepare("
                SELECT SUM(amount_paid) as paid
                FROM payments
                WHERE student_id = ? AND fee_id = ?
            ");
            $stmt->execute([$student_id, $fee['id']]);
            $p = $stmt->fetch();

            $paid = $p['paid'] ?? 0;
            $balance = $fee['amount'] - $paid;

            if ($paid == 0) {
                $status = "Unpaid";
            } elseif ($paid < $fee['amount']) {
                $status = "Partial";
            } else {
                $status = "Paid";
            }

            if (!empty($fee['deadline'])) {
                if (strtotime($fee['deadline']) < time() && $status != "Paid") {
                    $status = "Overdue";
                }
            }

            $progress = ($fee['amount'] > 0) ? ($paid / $fee['amount']) * 100 : 0;
        ?>

        <tr>
            <td><?= $fee['fee_name'] ?></td>
            <td>₱<?= number_format($fee['amount'],2) ?></td>

            <td>
                <?= !empty($fee['deadline']) 
                    ? date("M d, Y", strtotime($fee['deadline'])) 
                    : '-' ?>
            </td>

            <td>
                ₱<?= number_format($paid,2) ?>
                <div class="progress">
                    <div class="progress-bar bg-success" style="width: <?= $progress ?>%"></div>
                </div>
            </td>

            <td>₱<?= number_format($balance,2) ?></td>

            <td>
                <span class="badge 
                    <?= $status=='Paid'?'badge-paid':
                       ($status=='Partial'?'badge-partial':
                       ($status=='Overdue'?'badge-overdue':'badge-unpaid')) ?>">
                    <?= $status ?>
                </span>
            </td>
        </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

    <!-- LOGOUT -->
    <div class="logout-btn">
        <a href="logout.php" class="btn btn-danger btn-sm px-3">
            ⏻ Logout
        </a>
    </div>

</div>

</div>

</body>
</html>