<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Student Fees (API)</h3>

<div class="card p-3 mb-3">
<input id="student" class="form-control mb-2" placeholder="Student ID">
<input id="fee" class="form-control mb-2" placeholder="Fee ID">
<input id="amount" class="form-control mb-2" placeholder="Amount Paid">
<button onclick="addPayment()" class="btn btn-primary">Add</button>
</div>

<table class="table table-bordered">
<thead>
<tr>
<th>Student</th><th>Course</th><th>Fee</th><th>Total</th><th>Paid</th><th>Status</th><th>Action</th>
</tr>
</thead>
<tbody id="table"></tbody>
</table>

<script src="js/app.js"></script>
</body>
</html>