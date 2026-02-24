<?php include "db.php"; ?>

<?php

if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$password=password_hash($_POST['password'], PASSWORD_DEFAULT);

mysqli_query($conn,"INSERT INTO users(name,email,password) VALUES('$name','$email','$password')");

header("Location: login.php");
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link rel="stylesheet" href="style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="card-box">

<h3>Create Account</h3>

<form method="POST">

<input type="text" name="name" placeholder="Name" class="form-control mb-2" required>

<input type="email" name="email" placeholder="Email" class="form-control mb-2" required>

<input type="password" name="password" placeholder="Password" class="form-control mb-2" required>

<button name="register" class="btn btn-primary w-100">Register</button>

<p class="mt-2">Already have account? <a href="login.php">Login</a></p>

</form>

</div>

</body>
</html>