<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: chat.php");
    exit();
}

include "db.php";

if(isset($_POST['login'])){

$email = trim($_POST['email']);
$password = trim($_POST['password']);

if($email == "" || $password == ""){
    $error = "Please fill all fields";
}else{

$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if($user && password_verify($password,$user['password'])){

$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];

header("Location: chat.php");
exit();

}else{
$error = "Invalid email or password";
}

}

}
?>

<link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#4CAF50">

<form method="POST">

<div class="form-container">

<h2>Login</h2>

<?php
if(isset($error)){
echo "<p style='color:red'>$error</p>";
}
?>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

<p><a href="register.php">Create Account</a></p>

</div>

</form>