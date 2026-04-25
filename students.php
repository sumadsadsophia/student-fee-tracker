<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(120deg, #74ebd5, #acb6e5);">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">

    <div class="card shadow p-4" style="width:350px;">

        <h4 class="text-center mb-3">Student Login</h4>

       <input type="text" id="student_id" class="form-control">

       <button onclick="loginStudent()" class="btn btn-primary">
         Login
       </button>

       <p id="message" class="text-danger"></p>

        <div id="message" class="text-danger text-center mt-2"></div>

    </div>

</div>

<script src="js/app.js"></script>

</body>
</html>