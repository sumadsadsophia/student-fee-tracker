<?php
include '../config/db.php';
$data=json_decode(file_get_contents("php://input"));
$conn->prepare("DELETE FROM student_fees WHERE id=?")->execute([$data->id]);

echo json_encode(["message"=>"deleted"]);
?>