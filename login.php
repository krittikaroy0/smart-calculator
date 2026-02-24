<?php include "db.php"; ?>

<?php

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$res=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

$user=mysqli_fetch_assoc($res);

if($user && password_verify($password,$user['password'])){

$_SESSION['user']=$user['id'];

header("Location: index.php");

}else{

echo "Login failed";

}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link rel="stylesheet" href="style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="card-box">

<h3>Login</h3>

<form method="POST">

<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

<button name="login" class="btn btn-success w-100">Login</button>

<p class="mt-2"><a href="register.php">Create account</a></p>

</form>

</div>

</body>
</html>