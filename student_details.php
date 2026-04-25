<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['treasurer_id'])) {
    header("Location: treasurer_login.php");
    exit;
}

$student_pk = $_GET['id'] ?? null;

if (!$student_pk) {
    header("Location: view_students.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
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

/* =========================
   PRE-CALCULATE TOTALS (FIX)
========================= */
$total_paid = 0;
$total_fees = 0;

foreach ($fees as $fee) {

    $stmt = $conn->prepare("
        SELECT SUM(amount_paid) as paid
        FROM payments
        WHERE student_id = ? AND fee_id = ?
    ");
    $stmt->execute([$student_id, $fee['id']]);
    $payment = $stmt->fetch();

    $paid = $payment['paid'] ?? 0;

    $total_paid += $paid;
    $total_fees += $fee['amount'];
}

$total_balance = $total_fees - $total_paid;
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #74ebd5, #acb6e5);
    font-family: Arial;
}

.container-box {
    max-width: 1000px;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

.summary-card {
    border-radius: 12px;
    padding: 15px;
    color: white;
}

.table-wrapper {
    max-height: 500px;
    overflow-y: auto;
}

/* BADGES */
.badge-paid { background:#20c997; }
.badge-partial { background:#f59f00; }
.badge-unpaid { background:#fa5252; }
.badge-overdue { background:#c92a2a; }

.progress {
    height: 6px;
    margin-top: 5px;
}
</style>
</head>

<body>

<div class="container-box">

<h4><?= $student['student_name'] ?></h4>
<div class="text-muted">Student ID: <?= $student['student_id'] ?></div>
<div class="text-muted">Course ID: <?= $student['course_id'] ?></div>

<!-- SUMMARY (NOW ACCURATE) -->
<div class="row mt-3">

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
            <h5 class="d-flex align-items-center gap-2">
                ₱<?= number_format($total_balance,2) ?>

                <?php if ($total_balance > 0): ?>
                    <span class="badge bg-warning text-dark">Unpaid</span>
                <?php else: ?>
                    <span class="badge bg-success">Cleared</span>
                <?php endif; ?>
            </h5>
        </div>
    </div>

</div>

<hr>

<div class="table-wrapper">

<table class="table table-bordered text-center align-middle">

<thead>
<tr>
    <th>Fee</th>
    <th>Amount</th>
    <th>Deadline</th>
    <th>Paid</th>
    <th>Balance</th>
    <th>Status</th>
    <th>Payment</th>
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
    $payment = $stmt->fetch();

    $paid = $payment['paid'] ?? 0;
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

    <td>
        <?php if ($status != "Paid"): ?>
        <form method="POST" action="backend/add_payment.php">

            <input type="hidden" name="student_pk" value="<?= $student['id'] ?>">
            <input type="hidden" name="student_id" value="<?= $student_id ?>">
            <input type="hidden" name="fee_id" value="<?= $fee['id'] ?>">

            <input type="number"
                   name="amount_paid"
                   max="<?= $balance ?>"
                   class="form-control form-control-sm mb-1"
                   required>

            <button class="btn btn-success btn-sm w-100">
                Pay
            </button>

        </form>
        <?php else: ?>
            <span class="text-success">✔ Completed</span>
        <?php endif; ?>
    </td>
</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<a href="view_students.php" class="btn btn-secondary mt-3">Back</a>

</div>

</body>
</html>