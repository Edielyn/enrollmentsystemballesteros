<?php
session_start();
require_once 'student_function.php';
$message = '';

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $user = loginUser($username,$password);
    if($user){
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    }else{
        $message = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login</title>
</head>
<body>
<h2>Login</h2>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <input type="submit" name="login" value="Login">
</form>
<p style="color:red"><?= $message ?></p>
<p><a href="register.php">Register here</a></p>
</body>
</html>
