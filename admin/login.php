<?php
session_start();

if(isset($_SESSION['admin'])){
header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Login</title>

<link rel="stylesheet" href="../css/style.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>

body{
background:#f4f6f9;
}

.login-card{
max-width:420px;
margin:auto;
margin-top:80px;
}

.card-header{
background:#002147;
color:white;
font-size:20px;
font-weight:500;
}

.home-btn{
margin-left:10px;
}

</style>

</head>

<body>

<!-- HEADER -->
<div class="top-header">

<img src="../images/gbu_logo.png" height="70">

<div class="uni-title">
Gautam Buddha University
</div>

</div>


<!-- LOGIN FORM -->
<div class="container">

<div class="card login-card shadow">

<div class="card-header">
Admin Login
</div>

<div class="card-body">

<form method="post">

<div class="mb-3">

<label class="form-label">Username</label>

<input type="text" name="user" class="form-control" required>

</div>

<div class="mb-3">

<label class="form-label">Password</label>

<input type="password" name="pass" class="form-control" required>

</div>

<button class="btn btn-primary" name="login">
Login
</button>

<a href="../index.php" class="btn btn-secondary home-btn">
Result Portal
</a>

</form>

</div>

</div>

</div>


<!-- FOOTER -->
<footer style="background:#002147;color:white;padding:18px;text-align:center;margin-top:120px;">

© <?php echo date("Y"); ?> Gautam Buddha University  
Student Result Management System

</footer>

</body>

</html>

<?php

if(isset($_POST['login'])){

$user=$_POST['user'];
$pass=$_POST['pass'];

if($user=="admin" && $pass=="admin123"){

$_SESSION['admin']=true;

header("Location: dashboard.php");

}else{

echo "<script>alert('Invalid Login Credentials')</script>";

}

}

?>