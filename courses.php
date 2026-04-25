<?php include 'config/db.php'; ?>

<h2>Courses</h2>

<form method="POST" action="backend/add_course.php">
<input name="course_name" placeholder="Course Name">
<button>Add</button>
</form>  

<?php
include '../config/db.php';

$name = $_POST['course_name'];

$stmt = $conn->prepare("INSERT INTO courses(course_name) VALUES (?)");
$stmt->execute([$name]);

header("Location: ../courses.php");
?>