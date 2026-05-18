<?php

include_once('db.php');

// Remove remember-me token from database if present
if(isset($_COOKIE['remember_me'])){
    $token = $_COOKIE['remember_me'];
    $sql = "DELETE FROM `user_tokens` WHERE `token` = ?";
    $stmt = $conn->prepare($sql);
    if($stmt){
        $stmt->bind_param('s', $token);
        $stmt->execute();
    }
    setcookie('remember_me', '', time() - 3600, '/');
}

// Clear session
$_SESSION = array();
session_unset();
session_destroy();

header("Location: login.php");
exit();
