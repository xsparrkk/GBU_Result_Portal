<?php

session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
}

include("../config.php");

if(isset($_POST['submit'])){

$roll=$_POST['roll'];
$code=$_POST['code'];
$subject=$_POST['subject'];
$grade=$_POST['grade'];
$point=$_POST['point'];

mysqli_query($conn,"INSERT INTO results
(roll_no,subject_code,subject_name,grade,grade_point)
VALUES('$roll','$code','$subject','$grade','$point')");

echo "<script>alert('Result Added Successfully')</script>";

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Add Result</title>

<link rel="stylesheet" href="../css/style.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<!-- HEADER -->
<div class="top-header">

<img src="../images/gbu_logo.png" height="70">

<div class="uni-title">
Gautam Buddha University
</div>

</div>


<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#002147;">

<div class="container">

<a class="navbar-brand">Admin Panel</a>

<div class="collapse navbar-collapse">

<ul class="navbar-nav me-auto">

<li class="nav-item">
<a class="nav-link" href="dashboard.php">Dashboard</a>
</li>

<li class="nav-item">
<a class="nav-link" href="add_student.php">Add Student</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="add_result.php">Add Result</a>
</li>

<li class="nav-item">
<a class="nav-link" href="../index.php">Result Portal</a>
</li>

</ul>

<ul class="navbar-nav">
<li class="nav-item">
<a class="nav-link text-warning" href="logout.php">Logout</a>
</li>
</ul>

</div>

</div>

</nav>


<!-- PAGE CONTENT -->
<div class="container mt-5">

<div class="card mx-auto shadow" style="max-width:650px;">

<div class="card-header bg-primary text-white">
<h4>Add Student Result</h4>
</div>

<div class="card-body">

<form method="post">

<div class="mb-3">
<label>Roll Number</label>
<input type="text" name="roll" class="form-control" required>
</div>

<div class="mb-3">
<label>Subject Code</label>
<input type="text" name="code" class="form-control" required>
</div>

<div class="mb-3">
<label>Subject Name</label>
<input type="text" name="subject" class="form-control" required>
</div>

<div class="mb-3">
<label>Grade</label>
<input type="text" name="grade" class="form-control" required>
</div>

<div class="mb-3">
<label>Grade Point</label>
<input type="number" name="point" class="form-control" required>
</div>

<button class="btn btn-primary" name="submit">
Add Result
</button>

<a href="dashboard.php" class="btn btn-secondary">
Back to Dashboard
</a>

</form>

</div>

</div>

</div>


<!-- FOOTER -->
<footer style="background:#002147;color:white;padding:20px;text-align:center;margin-top:80px;">

© <?php echo date("Y"); ?> Gautam Buddha University  
Student Result Management System

</footer>

</body>
</html>