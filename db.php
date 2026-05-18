<?php

session_start();

$host = "127.0.0.1:3307";
$username = "root";
$pass = "";
$dbname = "cookie_session";

$conn = new mysqli($host,$username,$pass,$dbname);

if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>