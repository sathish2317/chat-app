<?php
include "db.php";

if(isset($_POST['register'])){

$username=$_POST['username'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

mysqli_query($conn,"INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')");

echo "Registered Successfully <a href='index.php'>Login</a>";

}

?>

<link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#4CAF50">

<form method="POST">



<div class="form-container">

<h2>Register</h2>

<input type="text" name="username" placeholder="Username">

<input type="email" name="email" placeholder="Email">

<input type="password" name="password" placeholder="Password">

<button name="register">Register</button>

<p><a href="index.php">Login</a></p>

</div>

</form>