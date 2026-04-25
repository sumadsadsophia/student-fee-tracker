<!DOCTYPE html>
<html>
<head>
<title>Treasurer Login</title>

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

/* Modern Card */
.login-card {
    width: 380px;
    padding: 35px;
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    text-align: center;
}

/* Title */
.login-card h3 {
    font-weight: 600;
    margin-bottom: 20px;
    color: #2c3e50;
}

/* Inputs */
.form-control {
    border-radius: 10px;
    padding: 10px 12px;
    margin-bottom: 12px;
    border: 1px solid #e0e0e0;
}

.form-control:focus {
    box-shadow: none;
    border-color: #74ebd5;
}

/* Buttons */
.btn-login {
    background: #198754;
    color: white;
    border-radius: 10px;
    padding: 10px;
    width: 100%;
    font-weight: 500;
    border: none;
    transition: 0.3s;
}

.btn-login:hover {
    background: #157347;
}

.btn-register {
    background: transparent;
    color: #0d6efd;
    border: 1px solid #0d6efd;
    border-radius: 10px;
    padding: 10px;
    width: 100%;
    font-weight: 500;
    margin-top: 8px;
    transition: 0.3s;
}

.btn-register:hover {
    background: #0d6efd;
    color: white;
}

.btn-back {
    background: #f1f3f5;
    color: #333;
    border-radius: 10px;
    padding: 10px;
    width: 100%;
    font-weight: 500;
    margin-top: 8px;
    border: none;
    transition: 0.3s;
}

.btn-back:hover {
    background: #e2e6ea;
}
</style>
</head>

<body>

<div class="login-card">

    <h3>Treasurer Login</h3>

    <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger py-2">
               No account found, Register first!
    </div>
<?php endif; ?>

    <form method="POST" action="backend/treasurer_login_process.php">

        <input type="text" name="username" class="form-control" placeholder="Username" required>

        <input type="password" name="password" class="form-control" placeholder="Password" required>

        <button type="submit" class="btn-login">Login</button>

    </form>

    <a href="treasurer_register.php" class="btn btn-register">
        Create Account
    </a>

    <a href="index.php" class="btn btn-back">
        Back to Main Menu
    </a>

</div>

</body>
</html>