<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['treasurer_id'])) {
    header("Location: treasurer_login.php");
    exit;
}

$course_id = $_SESSION['course_id'];
$search = $_GET['search'] ?? "";

// base query
$sql = "
SELECT * FROM students 
WHERE course_id = ?
AND (student_id LIKE ? OR student_name LIKE ?)
";

$stmt = $conn->prepare($sql);
$stmt->execute([
    $course_id,
    "%$search%",
    "%$search%"
]);

$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>View Students</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #74ebd5, #acb6e5);
    font-family: Arial;
}

.container-box {
    max-width: 900px;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

.search-box {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.table th {
    background: #f1f3f5;
}
</style>
</head>

<body>

<div class="container-box">

    <h4 class="mb-3">Students List</h4>

    <!-- SEARCH -->
    <form method="GET" class="search-box">

        <input type="text" name="search" class="form-control" placeholder="Search by ID or Name">

        <button class="btn btn-primary">Search</button>

        <a href="view_students.php" class="btn btn-secondary">Reset</a>

    </form>

    <!-- TABLE -->
    <table class="table table-bordered text-center">

        <thead>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Course</th>
                <th>View Fees</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach ($students as $s): ?>
            <tr>
                <td><?= $s['student_id'] ?></td>
                <td><?= $s['student_name'] ?></td>
                <td><?= $course_id ?></td>

                <td>
                    <a href="student_details.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-info">
                        View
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