<?php
session_start();
require "connect.php";

if ($_SERVER['REQUEST_METHOD']=="POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $stmt = mysqli_prepare($connect, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt,"s",$email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    if ($user && password_verify($password, $user['password'])) {
        if ($user['status'] == 'disabled') {
            die("Your account has been disabled by the Admin");
        }else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            if ($user['role']=="admin") {
                header("Location: admin_dashboard.php");
                exit();
            }elseif ($user['role']=="staff") {
                header("Location: staff_dashboard.php");
                exit();
            }else {
                header("Location: client_dashboard.php");
                exit();
            }
        }
    }else {
        echo "Invalid email or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
</head>
<body>
    <h1>Login to see the dashboard</h1>
    <form action="" method="post">
        <label for="email">Email: </label><br><br>
        <input type="email" name="email" id="email" placeholder="Enter your email here" required><br><br>
        <label for="password">Password: </label><br><br>
        <input type="password" name="password" id="password"required><br><br>
        <button type="submit">Login</button>
        <p>Don't have an account? <a href="register.php">register here</a></p>
    </form>
</body>
</html>