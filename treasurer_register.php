<!DOCTYPE html>
<html>
<head>
<title>Treasurer Register</title>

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

.card-box {
    width: 380px;
    padding: 35px;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    text-align: center;
}

h3 {
    font-weight: 600;
    margin-bottom: 20px;
    color: #2c3e50;
}

.form-control {
    border-radius: 10px;
    margin-bottom: 12px;
    padding: 10px;
}

.btn-register {
    background: #198754;
    color: white;
    border-radius: 10px;
    padding: 10px;
    width: 100%;
    border: none;
}

.btn-back {
    background: #f1f3f5;
    color: #333;
    border-radius: 10px;
    padding: 10px;
    width: 100%;
    border: none;
    margin-top: 8px;
}
</style>
</head>

<body>

<div class="card-box">

    <h3>Treasurer Register</h3>

    <?php if (isset($_GET['error']) && $_GET['error'] == 'match'): ?>
        <div class="alert alert-danger py-2">Password does not match!</div>
    <?php elseif (isset($_GET['error']) && $_GET['error'] == 'exists'): ?>
        <div class="alert alert-danger py-2">Username already exists!</div>
    <?php elseif (isset($_GET['success'])): ?>
        <div class="alert alert-success py-2">Account created successfully!</div>
    <?php endif; ?>

    <form method="POST" action="backend/treasurer_register_process.php">

        <input type="text" name="username" class="form-control" placeholder="Username" required>

        <input type="password" name="password" class="form-control" placeholder="Password" required>

        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>

        <select name="course_id" class="form-control" required>
            <option value="">Select Course</option>
            <?php
            include 'config/db.php';

            $stmt = $conn->prepare("SELECT * FROM courses");
            $stmt->execute();
            $courses = $stmt->fetchAll();

            foreach ($courses as $course) {
                echo "<option value='{$course['course_id']}'>{$course['course_name']}</option>";
            }
            ?>
        </select>

        <button type="submit" class="btn-register">Create Account</button>

    </form>

    <a href="treasurer_login.php">
        <button class="btn-back">Back to Login</button>
    </a>

</div>

</body>
</html>