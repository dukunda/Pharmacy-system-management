<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'staff')) {
    header("Location: login.php");
    exit();
}
require "connect.php";
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = mysqli_prepare($connect, "DELETE FROM medicines WHERE id = ?");
    mysqli_stmt_bind_param($stmt,"i",$id);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage_medecines.php");
        exit();
    }else {
        die("Error deleting record" . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
}
?>