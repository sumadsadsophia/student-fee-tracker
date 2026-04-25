<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Fees</h3>

<form method="POST" action="backend/add_fee.php">
<input name="fee_name" class="form-control mb-2" placeholder="Fee Name">
<input name="amount" class="form-control mb-2" placeholder="Amount">
<button class="btn btn-warning">Add</button>
</form>

<table class="table table-bordered mt-3">
<tr><th>ID</th><th>Name</th><th>Amount</th><th>Action</th></tr>

<?php
$res = $conn->query("SELECT * FROM fees");
foreach($res as $row){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['fee_name']}</td>
<td>{$row['amount']}</td>
<td><a href='backend/delete_fee.php?id={$row['id']}' class='btn btn-danger btn-sm'>Delete</a></td>
</tr>";
}
?>
</table>

</body>
</html>