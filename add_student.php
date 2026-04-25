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

    if ($course) {
        $course_name = $course['course_name'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>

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

/* SAME CARD STYLE */
.form-card {
    width: 380px;
    padding: 35px;
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    text-align: center;
}

h3 {
    font-weight: 600;
    margin-bottom: 10px;
    color: #2c3e50;
}

.course {
    font-size: 13px;
    color: #6c757d;
    margin-bottom: 20px;
}

/* INPUTS */
.form-control {
    border-radius: 10px;
    margin-bottom: 12px;
    padding: 10px;
}

/* BUTTONS */
.btn-save {
    background: #198754;
    color: white;
    border-radius: 10px;
    padding: 10px;
    width: 100%;
    border: none;
    margin-top: 5px;
}

.btn-save:hover {
    background: #157347;
}

.btn-back {
    background: #f1f3f5;
    color: #333;
    border-radius: 10px;
    padding: 10px;
    width: 100%;
    border: none;
    margin-top: 10px;
}

.btn-back:hover {
    background: #e2e6ea;
}
</style>
</head>

<body>

<div class="form-card">

    <h3>Add Student</h3>

    <div class="course">
        Class: <strong><?php echo $course_name; ?></strong>
    </div>

    <form method="POST" action="backend/add_student_process.php">

        <input type="text" name="student_id" class="form-control" placeholder="Student ID" required>

        <input type="text" name="student_name" class="form-control" placeholder="Name" required>

        <!-- AUTO COURSE (HIDDEN) -->
        <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">

        <button type="submit" class="btn-save">Save</button>

    </form>

    <a href="treasurer_dashboard.php">
        <button class="btn-back">Back</button>
    </a>

</div>

</body>
</html>