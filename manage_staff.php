<?php
session_start();
if (!isset($_SESSION['user_id'])||($_SESSION['role'] != 'admin')) {
    header("Location: login.php");
    exit();
}
require "connect.php";
if (isset($_GET['action']) && ($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    $new_status = ($action == 'disable') ? 'disabled' : 'active';
    $stmt = mysqli_prepare($connect, "UPDATE users SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt,"si",$new_status,$id);
    mysqli_stmt_execute($stmt);
    header("Location: manage_staff.php");
    exit();
}
$sql = "SELECT * FROM users WHERE role = 'staff'";
$result = mysqli_query($connect, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Staff Accounts</title>
</head>
<body>
    <h1>Manage Staff Accounts</h1>
    <a href="<?php echo $_SESSION['role'] ?>_dashboard">Back to dashboard</a> |
    <a href="logout.php">Logout</a>
    <hr>
    <table border = "1">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>action</th>
        </tr>
        <?php while($staff = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $staff['id'] ?></td>
            <td><?php echo htmlspecialchars($staff['full_name']); ?></td>
            <td><?php echo htmlspecialchars($staff['email']); ?></td>
            <td>
                <strong style="color: <?php echo ($staff['status'] == 'active') ? 'green' : 'red';?>">
                    <?php echo strtoupper($staff['status']) ?>
                </strong>
            </td>
            <td>
                <?php if($staff['status']=='active'): ?>
                    <a href="manage_staff.php?action=disable&id=<?php echo $staff['id']; ?>" style="color: red;">Disable</a>
                <?php else: ?>
                    <a href="manage_staff.php?action=enable&id=<?php echo $staff['id']; ?>" style="color: green;">Enable</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>