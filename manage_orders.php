<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'staff')) {
    header("Location: login.php");
    exit();
}
require "connect.php";
if (isset($_GET['action']) && ($_GET['id'])) {
    $order_id = $_GET['id'];
    $action = $_GET['action'];
    if ($action == 'approve') {
        //get order detailes
        $stmt = mysqli_prepare($connect, "SELECT medecine_id, quantity FROM orders WHERE id = ?");
        mysqli_stmt_bind_param($stmt,"i",$order_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $order = mysqli_fetch_assoc($res);

        //check the stock again to be safe
        $stmt_stock = mysqli_prepare($connect,"SELECT stock_quantity FROM medicines WHERE id = ?");
        mysqli_stmt_bind_param($stmt_stock, "i",$order['medecine_id']);
        mysqli_stmt_execute($stmt_stock);
        $res_stock = mysqli_stmt_get_result($stmt_stock);
        $med = mysqli_fetch_assoc($res_stock);
        if ($order['quantity'] <= $med['stock_quantity']) {
            $new_stock = $med['stock_quantity']- $order['quantity'];
            $update_stock = mysqli_prepare($connect, "UPDATE medicines SET stock_quantity = ? WHERE id = ?");
            mysqli_stmt_bind_param($update_stock,"ii",$new_stock,$order['medecine_id']);
            mysqli_stmt_execute($update_stock);
            
            //mark order as approved
            $update_order = mysqli_prepare($connect,"UPDATE orders SET status = 'approved' WHERE id = ?");
            mysqli_stmt_bind_param($update_order,"i",$order_id);
            mysqli_stmt_execute($update_order);
        }else {
            die("Error: Not enough stock to fulfill the order.");
        }
    }elseif ($action == 'reject') {
        $update_order = mysqli_prepare($connect, "UPDATE orders SET status = 'rejected' WHERE id = ?");
        mysqli_stmt_bind_param($update_order,"i",$order_id);
        mysqli_stmt_execute($update_order);
    }
    header("Location: manage_orders.php");
    exit();
}
$pend_sql = "SELECT orders.*, users.full_name AS client_name, medicines.name AS med_name
            FROM orders
            JOIN users ON orders.client_id=users.id
            JOIN medicines ON orders.medecine_id = medicines.id
            WHERE orders.status = 'pending'
            ORDER BY orders.order_date ASC";
$pend_result = mysqli_query($connect, $pend_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage orders</title>
</head>
<body>
    <h1>Pending Orders</h1>
    <a href="<?php echo $_SESSION['role']; ?>_dashboard.php">Back to dashboard</a>
    <a href="logout.php">Logout</a>
    <hr>
    <table border="1">
        <tr>
            <th>Order ID</th>
            <th>Date</th>
            <th>Client Name</th>
            <th>Medicines</th>
            <th>Quantity</th>
            <th>Action</th>
        </tr>
        <?php while($rows = mysqli_fetch_assoc($pend_result)): ?>
        <tr>
            <td><?php echo $rows['id']; ?></td>
            <td><?php echo $rows['order_date']; ?></td>
            <td><?php echo htmlspecialchars($rows['client_name']); ?></td>
            <td><?php echo htmlspecialchars($rows['med_name']);  ?></td>
            <td><?php echo $rows['quantity']; ?></td>
            <td>
                <a href="manage_orders.php?action=approve&id=<?php echo $rows['id']; ?>" style="color: green;">Approve</a>
                <a href="manage_orders.php?action=reject&id=<?php echo $rows['id']; ?>" style="color: red;">Reject</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>