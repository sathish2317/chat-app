<?php

include "db.php";

$sender=$_SESSION['user_id'];
$message=$_POST['message'];

mysqli_query($conn,"INSERT INTO messages(sender_id,message)
VALUES('$sender','$message')");

?>