<?php

include_once('db.php');

if($_SERVER['REQUEST_METHOD']=="POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT `id`, `username`, `password` FROM `users` WHERE `username`=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s',$username);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows === 1){
        $stmt->bind_result($user_id, $db_username, $db_password);
        $stmt->fetch();

        if(password_verify($password, $db_password)){
            $_SESSION['is_logged_in'] = true;
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $db_username;

            if(isset($_POST['remember_me'])){
                $token = bin2hex(random_bytes(32));

                $cookie_expire = time() + (30 * 24 * 60 * 60);
                $mysql_date_format = date('Y-m-d H:i:s', $cookie_expire);

                $sql = "INSERT INTO `user_tokens`(`user_id`,`token`,`expires_at`)VALUES(?,?,?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('iss',$_SESSION['user_id'],$token,$mysql_date_format);
                $stmt->execute();

                setcookie('remember_me',$token,$cookie_expire,'/');
            }
            header("Location: index.php");
            exit();
        }
        }
         $msg = "Invalid username or password";
    }

   

?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php if(isset($msg)): ?>
        <p><?php echo $msg; ?></p>
    <?php endif; ?>
    <form method="POST" action="login.php">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <label for="remember_me">Remember Me:</label>
        <input type="checkbox" id="remember_me" name="remember_me"><br><br>
        <input type="submit" value="Login">
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</body>
</html>