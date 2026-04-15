<?php

session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
}

include("../config.php");

if(isset($_POST['submit'])){

$name=$_POST['name'];
$roll=$_POST['roll'];

mysqli_query($conn,"INSERT INTO students(name,roll_no,department,semester)
VALUES('$name','$roll','SOICT',5)");

echo "<script>alert('Student Added Successfully')</script>";
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Add Student</title>

<link rel="stylesheet" href="../css/style.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<div class="top-header">

<img src="../images/gbu_logo.png" height="70">

<div class="uni-title">
Gautam Buddha University
</div>

</div>

<div class="container mt-5">

<div class="card mx-auto" style="width:500px">

<div class="card-header bg-success text-white">
Add Student
</div>

<div class="card-body">

<form method="post">

<div class="mb-3">
<label>Student Name</label>
<input type="text" name="name" class="form-control">
</div>

<div class="mb-3">
<label>Roll Number</label>
<input type="text" name="roll" class="form-control">
</div>

<button class="btn btn-success" name="submit">
Add Student
</button>

<a href="dashboard.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</div>

</body>
</html>