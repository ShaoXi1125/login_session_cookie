<?php

//Start the session

session_start();

$username = "John";

$_SESSION['username'] = $username;


setcookie('username',"CHEN",time()+30);
?>