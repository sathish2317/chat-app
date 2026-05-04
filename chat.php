<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>



<?php
include "db.php";
mysqli_query($conn,"ALTER TABLE messages AUTO_INCREMENT = 1");
if(!isset($_SESSION['user_id'])){
header("Location:index.php");
}

?>

<!DOCTYPE html>
<html>

<head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="manifest" href="manifest.json">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
<meta name="theme-color" content="#4CAF50">

<title>Chat App</title>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>

#chat-box{
height:300px;
border:1px solid #ccc;
overflow:auto;
padding:10px;
margin-bottom:10px;
}

</style>

</head>

<body>

<link rel="stylesheet" href="style.css">

<div class="chat-wrapper">

<div class="chat-header">
Chat App
<a class="logout" href="logout.php">Logout</a>
</div>

<div id="chat-box"></div>

<div class="chat-input">
<input type="text" id="message" placeholder="Type message">
<button onclick="sendMessage()">Send</button>
</div>

</div>

<script>

const secretKey = "myChatSecret123";

function loadMessages(){

$("#chat-box").load("fetch_messages.php", function(){

decryptMessages();

});

}

setInterval(loadMessages,1000);
loadMessages();


function sendMessage(){

var msg = document.getElementById("message").value;

if(msg.trim() === "") return;

var encrypted = CryptoJS.AES.encrypt(msg, secretKey).toString();

$.post("send_message.php",{message:encrypted});

document.getElementById("message").value="";

}


function decryptMessages(){

document.querySelectorAll(".message").forEach(function(el){

let encrypted = el.getAttribute("data-msg");

if(!encrypted) return;

let bytes = CryptoJS.AES.decrypt(encrypted, secretKey);

let decrypted = bytes.toString(CryptoJS.enc.Utf8);

let msgBox = el.querySelector(".msg-text");

if(msgBox && decrypted){
msgBox.innerText = decrypted;
}

});

}

</script>

</body>

</html>