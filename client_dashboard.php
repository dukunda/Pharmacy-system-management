<?php 
session_start();
if (!isset($_SESSION['user_id'])||($_SESSION['role'] != 'client')) {
    header("Location: login.php");
    exit();
}
require "connect.php";
$med_results = mysqli_query($connect, "SELECT * FROM medicines WHERE stock_quantity > 0");
if ($_SERVER['REQUEST_METHOD']=="POST") {
    $medecine_id = $_POST['medecine_id'];
    $quantity = $_POST['quantity'];
    $client_id = $_SESSION['user_id'];
    $check = mysqli_prepare($connect, "SELECT * FROM medicines WHERE id = ?");
    mysqli_stmt_bind_param($check,"i",$medecine_id);
    mysqli_stmt_execute($check);
    $get_result = mysqli_stmt_get_result($check);
    $med = mysqli_fetch_assoc($get_result);
    if ($quantity > $med['stock_quantity']) {
        $error = "<p style='color: red;'>Not enough stock available for this medecine</p>";
    }else {
        $sql = "INSERT INTO orders(client_id,medecine_id,quantity) VALUES(?,?,?)";
        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt,"iii",$client_id,$medecine_id,$quantity);
        if (mysqli_stmt_execute($stmt)) {
            $success = "<p style='color: green;'>Order requested successfully!! Waiting staff approval.</p>";
        }
    }
}
$client_id = $_SESSION['user_id'];
$hist_sql = "SELECT orders.*, medicines.name AS med_name 
            FROM orders
            JOIN medicines ON orders.medecine_id=medicines.id
            WHERE orders.client_id = ?
            ORDER BY orders.order_date DESC";
$hist = mysqli_prepare($connect, $hist_sql);
mysqli_stmt_bind_param($hist,"i",$client_id);
mysqli_stmt_execute($hist);
$RESULT = mysqli_stmt_get_result($hist);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard</title>
</head>
<body>
    <h1>Welcome to the Client Dashboard</h1>
    <p>Hello, <?php echo $_SESSION['full_name']; ?>! You are logged in as a client.</p>
    <a href="logout.php">Logout</a>
    <hr>
    <h3>Available Medicines</h3>
    <?php if (isset($success)) {
        echo $success;
    } ?>
    <table border="1">
        <tr>
            <th>Medicines</th>
            <th>price</th>
            <th>In stock</th>
            <th>Order</th>
        </tr>
        <?php while($meds = mysqli_fetch_assoc($med_results)):?>
        <tr>
            <td><?php echo htmlspecialchars($meds['name']); ?></td>
            <td><?php echo $meds['price']; ?></td>
            <td><?php echo $meds['stock_quantity'] ?></td>
            <td>
                <form action="" method="post" style="display: flex;gap: 5px;">
                    <input type="hidden" name="medecine_id" value="<?php echo $meds['id']; ?>">
                    <input type="number" name="quantity" id="quantity" min="1" max="<?php echo $meds['stock_quantity']; ?>" required style="width: 60px;">
                    <button type="submit">Request</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <hr>
    <h3>Order history</h3>
    <table border="1">
        <tr>
            <th>DATE</th>
            <th>MEDICINE</th>
            <th>QUANTITY</th>
            <th>STATUS</th>
        </tr>
        <?php while($result_client = mysqli_fetch_assoc($RESULT)): ?>
        <tr>
            <td><?php echo $result_client['order_date']; ?></td>
            <td><?php echo htmlspecialchars($result_client['med_name']); ?></td>
            <td><?php echo $result_client['quantity'] ?></td>
            <td>
                <?php if($result_client['status']=='pending'){
                    echo "<p style='color: orange;'>" . strtoupper($result_client['status']) . "</p>";
                }elseif($result_client['status']=='approved'){
                    echo "<p style='color: green;'>" . strtoupper($result_client['status']) . "</p>";
                }else {
                    echo "<p style='color: red;'>" . strtoupper($result_client['status']) . "</p>";
                } ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>