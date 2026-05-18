<?php

include_once('db.php');

if(isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true){
    // user is already logged in
} elseif(isset($_COOKIE['remember_me'])){
    $cookie_token = $_COOKIE['remember_me'];

    $sql = "SELECT u.id, u.username FROM `user_tokens` as t JOIN `users` as u 
            ON t.user_id = u.id WHERE t.token = ? AND t.expires_at > NOW()";
    $stmt = $conn->prepare($sql);
    if($stmt){
        $stmt->bind_param('s',$cookie_token);
        $stmt->execute();
        $result = method_exists($stmt, 'get_result') ? $stmt->get_result() : null;
        if($result && $result->num_rows > 0){
            $row = $result->fetch_assoc();
            $_SESSION['is_logged_in'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
        } else {
            setcookie('remember_me', '', time() - 3600, '/');
            header("Location: login.php");
            exit();
        }
    } else {
        // DB error, redirect to login
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
    <p>This is the home page.</p>
    <a href="logout.php">Logout</a>
</body>
</html>