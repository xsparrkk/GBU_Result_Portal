<?php

include("config.php");
$roll=$_POST['roll'];
$dept=$_POST['department'];
$sem=$_POST['semester'];

$q=mysqli_query($conn,"SELECT * FROM students WHERE roll_no='$roll' AND department='$dept' AND semester='$sem'");

if(mysqli_num_rows($q)>0){
$s=mysqli_fetch_assoc($q);

echo "<link rel='stylesheet' href='css/style.css'>";
echo "<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css'>";
echo "
<div class='top-header'>

<img src='images/gbu_logo.png'>

<div class='uni-title'>
Gautam Buddha University
</div>

</div>

<div class='navbar-custom'>

<a href='index.php'>Home</a>
<a href='#'>Notices</a>
<a href='#'>Results</a>
<a href='admin/login.php'>Admin Login</a>

</div>
";

echo "<div class='container mt-4'>";

echo "<h3>Result</h3>";
echo "Name: ".$s['name']."<br>";
echo "Roll: ".$s['roll_no']."<br><br>";

$res=mysqli_query($conn,"SELECT * FROM results WHERE roll_no='$roll'");

echo "<table class='table table-bordered'>
<tr><th>Code</th><th>Subject</th><th>Grade</th><th>Point</th></tr>";

$total=0;$count=0;

while($r=mysqli_fetch_assoc($res)){
echo "<tr>
<td>".$r['subject_code']."</td>
<td>".$r['subject_name']."</td>
<td>".$r['grade']."</td>
<td>".$r['grade_point']."</td>
</tr>";

$total+=$r['grade_point'];
$count++;
}

echo "</table>";

if($count > 0){
    $sgpa = round($total/$count,2);
}else{
    $sgpa = 0;
}
if(mysqli_num_rows($res) == 0){
    echo "<div class='alert alert-warning'>
    Result not uploaded yet for this student.
    </div>";
}

if($sgpa<4){$status="FAIL";$class="fail";}
else{$status="PASS";$class="pass";}

echo "<div class='result-box'>";
echo "<h4>SGPA: $sgpa</h4>";
echo "<h4 class='$class'>Result: $status</h4>";
echo "</div>";

echo "<button onclick='window.print()' class='btn btn-primary mt-3'>Print Result</button>";

echo "<h5 class='mt-4'>Grade Legend</h5>
<table class='table table-bordered'>
<tr><th>Grade</th><th>Point</th></tr>
<tr><td>O</td><td>10</td></tr>
<tr><td>A+</td><td>9</td></tr>
<tr><td>A</td><td>8</td></tr>
<tr><td>B+</td><td>7</td></tr>
<tr><td>B</td><td>6</td></tr>
<tr><td>C</td><td>5</td></tr>
<tr><td>P</td><td>4</td></tr>
<tr><td>F</td><td>0</td></tr>
</table>";

echo "</div>";

}else{echo "Result not found";}
?>