<?php
include "db.php";

$exp=$_POST['exp'];
$res=$_POST['res'];
$user=$_SESSION['user'];

mysqli_query($conn,"INSERT INTO history(user_id,expression,result) VALUES('$user','$exp','$res')");
?>