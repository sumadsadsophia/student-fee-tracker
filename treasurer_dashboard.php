<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['treasurer_id'])) {
    header("Location: treasurer_login.php");
    exit;
}

$course_id = $_SESSION['course_id'] ?? null;

$course_name = "Not Assigned";

if ($course_id) {
    $stmt = $conn->prepare("SELECT course_name FROM courses WHERE course_id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch();

    if ($course && isset($course['course_name'])) {
        $course_name = $course['course_name'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Treasurer Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #74ebd5, #acb6e5);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: Arial, sans-serif;
}

/* CARD */
.login-card {
    width: 380px;
    padding: 40px 35px;
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    text-align: center;
}

/* TITLE */
.login-card h3 {
    font-weight: 600;
    margin-bottom: 8px;
    color: #2c3e50;
}

/* COURSE TEXT */
.course {
    font-size: 13px;
    color: #6c757d;
    margin-bottom: 25px;
}

/* BUTTONS */
.btn-action {
    width: 100%;
    border-radius: 10px;
    padding: 11px;
    font-weight: 500;
    margin-bottom: 12px; /* more breathing space */
}

/* SOFTER COLORS (LESS HEAVY LOOK) */
.btn-primary { background: #198754; border: none; }
.btn-primary:hover { background: #157347; }

.btn-success { background: #4a6cf7; border: none; }
.btn-success:hover { background: #3b5bdb; }

.btn-warning { background: #f59f00; border: none; color: white; }
.btn-warning:hover { background: #e67700; }

.btn-danger { background: #e03131; border: none; }
.btn-danger:hover { background: #c92a2a; }

.btn-secondary {
    background: #f1f3f5;
    color: #333;
    border: none;
}
.btn-secondary:hover {
    background: #e9ecef;
}

/* SUBTLE DIVIDER SPACE (OPTIONAL CLEAN LOOK) */
.spacer {
    height: 8px;
}

</style>
</head>

<body>

<div class="login-card">

    <h3>Treasurer Dashboard</h3>

    <div class="course">
        Course/Class: <strong><?php echo $course_name; ?></strong>
    </div>

    <div class="spacer"></div>

    <a href="add_student.php" class="btn btn-primary btn-action">Add Student</a>

    <div class="spacer"></div>

    <a href="view_students.php" class="btn btn-success btn-action">View Students</a>

    <div class="spacer"></div>

    <a href="add_fee.php" class="btn btn-warning btn-action">Add Fee</a>

    <div class="spacer"></div>

    <a href="remove_fee.php" class="btn btn-danger btn-action">Remove Fee</a>

    <div class="spacer"></div>

    <a href="logout.php" class="btn btn-secondary btn-action">Logout</a>

</div>

</body>
</html>