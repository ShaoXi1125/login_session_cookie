<?php

include_once('db.php');


$msg = "";

if($_SERVER['REQUEST_METHOD']=="POST"){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'],PASSWORD_DEFAULT);

    $sql = "INSERT INTO `users`(`username`, `password`) VALUES (?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ss',$username,$password);
    if($stmt->execute()) {
        $msg = "User registered successfully";
    } else {
        $msg = "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <h2>Register</h2>
    <p><?php echo $msg; ?></p>

    <form action="register.php" method="post">
        <label for="username">Username: </label>
        <input type="text" name='username' id="username" required><br><br>
        <label for="password">Password: </label>
        <input type="password" name='password' id="password" required><br><br>
        <input type="submit" value="Register">
    </form>
    <br>
    <p>Already have an account?<a href="login.php"> Login here.</a></p>
    
</body>
</html> 