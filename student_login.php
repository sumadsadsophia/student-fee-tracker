<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(120deg, #74ebd5, #acb6e5);
        }

        .login-card {
            width: 350px;
            padding: 30px;
            border-radius: 15px;
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
    </style>
</head>

<body>

<div class="login-card">

    <h3 class="text-center mb-3">Student Login</h3>

    <input type="text" id="student_id" class="form-control mb-3" placeholder="Enter Student ID">

    <button onclick="loginStudent()" class="btn btn-primary w-100 mb-2">
        Login
    </button>

    <a href="index.php" class="btn btn-secondary w-100">
        Back
    </a>

    <p id="message" class="text-danger text-center mt-2"></p>

</div>

<script src="js/app.js"></script>

</body>
</html>