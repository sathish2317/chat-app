<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost","root","","chat_app");

if(!$conn){
    die("Database connection failed");
}

?>

