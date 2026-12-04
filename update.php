<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'staff')) {
    header("Location: login.php");
    exit();
}
require "connect.php";
if ($_SERVER['REQUEST_METHOD']=="POST") {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $cat_id = $_POST['cat_id'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $date = $_POST['date'];
    $sql = "UPDATE medicines SET category_id = ?, name = ?, price = ?, stock_quantity = ?, expiry_date = ? WHERE id= ?";
    $stmt = mysqli_prepare($connect,$sql);
    mysqli_stmt_bind_param($stmt,"isdisi",$cat_id,$name,$price,$quantity,$date,$id);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage_medecines.php");
        exit();
    }else {
        die("error: updating medecine failed" . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
}
?>