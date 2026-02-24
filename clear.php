<?php
include "db.php";

$user=$_SESSION['user'];

mysqli_query($conn,"DELETE FROM history WHERE user_id='$user'");
?>