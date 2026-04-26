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

.login-card {
    width: 380px;
    padding: 35px;
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    text-align: center;
}

.form-control {
    border-radius: 10px;
    padding: 10px 12px;
    margin-bottom: 12px;
}

.btn-login {
    background: #198754;
    color: white;
    border-radius: 10px;
    padding: 10px;
    width: 100%;
    border: none;
}

.btn-register {
    background: transparent;
    color: #0d6efd;
    border: 1px solid #0d6efd;
    border-radius: 10px;
    padding: 10px;
    width: 100%;
    margin-top: 8px;
}
</style>
</head>

<body>

<div class="login-card">

    <h3>Treasurer Login</h3>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger py-2">Invalid username or password!</div>
    <?php endif; ?>

    <form method="POST" action="backend/treasurer_login_process.php">

        <input type="text" name="username" class="form-control" placeholder="Username" required>

        <input type="password" name="password" class="form-control" placeholder="Password" required>

        <button type="submit" class="btn-login">Login</button>

    </form>

    <a href="treasurer_register.php" class="btn btn-register">
        Create Account
    </a>

</div>

</body>
</html>