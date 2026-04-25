<!DOCTYPE html>
<html>
<head>
<title>Main Form</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { 
    background: linear-gradient(120deg, #74ebd5, #acb6e5);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: Arial, sans-serif;
}

/* Card Design */
.card-box {
    width: 380px;
    padding: 35px;
    border-radius: 18px;
    background: white;
    box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    text-align: center;
    transition: 0.3s;
}

.card-box:hover {
    transform: translateY(-5px);
}

/* Title */
.card-box h3 {
    font-weight: bold;
    margin-bottom: 25px;
    color: #333;
}

/* Buttons */
.btn-custom-student {
    background: #0d6efd;
    color: white;
    border-radius: 10px;
    padding: 12px;
    font-weight: 500;
    transition: 0.3s;
}

.btn-custom-student:hover {
    background: #0b5ed7;
}

/* Treasurer Button (Different Color) */
.btn-custom-treasurer {
    background: #198754;
    color: white;
    border-radius: 10px;
    padding: 12px;
    font-weight: 500;
    transition: 0.3s;
}

.btn-custom-treasurer:hover {
    background: #157347;
}

/* spacing */
.btn {
    width: 100%;
    margin-bottom: 12px;
}
</style>
</head>

<body>

<div class="card-box">

    <h3>Student Fee Tracker</h3>

   <a href="student_login.php" class="btn btn-custom-student">
    Student
    </a>

    <a href="treasurer_login.php" class="btn btn-custom-treasurer">
        Treasurer
    </a>

</div>

</body>
</html>