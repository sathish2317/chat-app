<?php

include "db.php";

$current_user = $_SESSION['user_id'];

$result = mysqli_query($conn,"
SELECT messages.*, users.username 
FROM messages 
JOIN users ON users.id = messages.sender_id
ORDER BY messages.id ASC
");

while($row = mysqli_fetch_assoc($result)){

if($row['sender_id'] == $current_user){

echo "<div class='message sent' data-msg='".$row['message']."'>
<b>".$row['username']."</b><br>
<span class='msg-text'></span>
</div>";

}else{

echo "<div class='message received' data-msg='".$row['message']."'>
<b>".$row['username']."</b><br>
<span class='msg-text'></span>
</div>";

}

}

?>