<?php
require "connect.php";
if ($_SERVER['REQUEST_METHOD']=="POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    $secret = $_POST['secret'];
    if ($password != $confirm) {
        die("Password does not match <a href='register.php'>Go back</a>");
    }else{
        $pass = password_hash($password, PASSWORD_DEFAULT);
    }
    $role = ($secret==1234)? 'staff':'client';
    $sql = "INSERT INTO users(full_name,email,password,role) VALUES(?,?,?,?)";
    $stmt = mysqli_prepare($connect,$sql);
    mysqli_stmt_bind_param($stmt,"ssss",$full_name,$email,$pass,$role);
    if (mysqli_stmt_execute($stmt)) {
        echo "<p style='color: green;'>Account was created Successfully as Staff account</p><a href='login.php'>Goback to login</a>";
    }else {
        die("Failed creatig an account" . mysqli_stmt_error());
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Us</title>
</head>
<body>
    <h1>Create account to join our community</h1>
    <h3>Fill the form</h3>
    <form action="" method="post">
        <label for="full_name">Full Name: </label><br><br>
        <input type="text" name="full_name" id="full_name" placeholder="Enter your full name" required><br><br>
        <label for="email">Email: </label><br><br>
        <input type="email" name="email" id="email" placeholder="johndoe@example.com" required><br><br>
        <label for="password">Password</label><br><br>
        <input type="password" name="password" id="password" required><br><br>
        <label for="confirm">Confirm password</label><br><br>
        <input type="password" name="confirm" id="confirm" required><br><br>
        <label for="secret">Secret code(Optional): </label>
        <input type="number" name="secret" id="secret">
        <button type="submit">Register</button><p>Already have an account <a href="login.php">Login here</a></p>
    </form>
</body>
</html>