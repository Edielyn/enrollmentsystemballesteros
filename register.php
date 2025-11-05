<?php
session_start();
require_once 'student_function.php';
$message = '';

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    if($username && $password){
        registerUser($username,$password);
        $message = "Account created successfully! You can <a href='login.php'>login</a> now.";
    }else{
        $message = "Please fill all fields!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register</title>
</head>
<body>
<h2>Register</h2>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <input type="submit" name="register" value="Register">
</form>
<p style="color:red"><?= $message ?></p>
<p><a href="login.php">Login here</a></p>
</body>
</html>
