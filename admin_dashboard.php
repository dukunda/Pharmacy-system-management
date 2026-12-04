<?php 
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'staff')) {
    header("Location: login.php");
    exit();
}
require "connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Dashboard</title>
</head>
<body>
    <h1>Welcome to the Administrator Account</h1>
    <p>hii, <?php echo $_SESSION['full_name'] ?>. You are logged in as an Administrator.</p>
    <a href="logout.php">Logout</a><br><br>
    <h3>Menu</h3>
    <ul>
        <li><a href="manage_medecines.php">Manage medecines</a></li>
        <li><a href="manage_orders.php">Manage Orders</a></li>
        <li><a href="manage_staff.php">Manage Staff accounts</a></li>
    </ul>
</body>
</html>