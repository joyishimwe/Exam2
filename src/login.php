<?php
session_start(); // MUST be first line

if(isset($_POST['login'])){
    $conn = new mysqli("25rp18841_db", "root", "rootpassword", "25rp18841_shareride_db");

    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM tbl_users WHERE user_email='$email'");

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['user_password'])){
            $_SESSION['user_id'] = $row['user_id'];  // example
            echo "Login successful!";
        } else {
            echo "Wrong password!";
        }
    } else {
        echo "Email not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<form method="POST">
    <input type="email" name="email" placeholder="Email"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <button name="login">Login</button>
</form>
</body>
</html>
