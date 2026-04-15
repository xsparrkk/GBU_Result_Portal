<?php

session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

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

<a class="navbar-brand" href="#">Admin Panel</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarNav">

<ul class="navbar-nav me-auto">

<li class="nav-item">
<a class="nav-link active" href="dashboard.php">Dashboard</a>
</li>

<li class="nav-item">
<a class="nav-link" href="add_student.php">Add Student</a>
</li>

<li class="nav-item">
<a class="nav-link" href="add_result.php">Add Result</a>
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


<!-- DASHBOARD CONTENT -->
<div class="container mt-5">

<h2>Admin Dashboard</h2>


<div class="row mt-5">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h5>Add Student</h5>

<p>Register a new student in the system</p>

<a href="add_student.php" class="btn btn-success">Open</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h5>Add Result</h5>

<p>Upload subject results</p>

<a href="add_result.php" class="btn btn-primary">Open</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h5>Go to Result Portal</h5>

<p>Check student result page</p>

<a href="../index.php" class="btn btn-warning">Open</a>

</div>

</div>

</div>

</div>

</div>


<!-- FOOTER -->
<footer style="background:#002147;color:white;padding:20px;text-align:center;margin-top:80px;">

© <?php echo date("Y"); ?> Gautam Buddha University  
Student Result Management System

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>