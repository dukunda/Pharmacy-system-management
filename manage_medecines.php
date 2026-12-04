<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'staff')) {
    header("Location: login.php");
    exit();
}
require "connect.php";
if ($_SERVER['REQUEST_METHOD']=="POST") {
    $med_name = trim($_POST['med_name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $date = $_POST['date'];
    $sql = "INSERT INTO medicines(category_id,name,price,stock_quantity,expiry_date) VALUES(?,?,?,?,?)";
    $stmt = mysqli_prepare($connect,$sql);
    mysqli_stmt_bind_param($stmt,"isdis",$category_id,$med_name,$price,$quantity,$date);
    if(mysqli_stmt_execute($stmt)){
        echo "<p style='color: green;'>med Added Successfully</p>";
    }else {
        die("Error: failed adding med" . mysqli_stmt_error($stmt));
    }    
}
$result = mysqli_query($connect, "SELECT * FROM categories");
$sql_out = "SELECT medicines.*, categories.name AS category_name 
            FROM medicines
            JOIN categories 
            ON medicines.category_id=categories.id
            ORDER BY medicines.name ASC";
$med_result = mysqli_query($connect,$sql_out);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage medecines</title>
</head>
<body>
    <h1>Manage medecines</h1>
    <a href="<?php echo $_SESSION['role'] ?>_dashboard.php">Back to dashboard</a>
    <a href="logout.php">Logout</a>
    <h3>Add new medecine</h3>
    <form action="" method="post">
        <input type="text" name="med_name" id="med_name" placeholder="Enter the medecine name" required><br><br>
        <select name="category_id" id="select_id" required>
            <option value="">----select meds category</option>
            <?php while($rows = mysqli_fetch_assoc($result)): ?>
            <option value="<?php echo $rows['id']; ?>"><?php echo $rows['name']; ?></option>
            <?php endwhile; ?>
        </select><br><br>
        <input type="number" name="price" id="price" step="0.01" placeholder="price(RWF)" required><br><br>
        <input type="number" name="quantity" id="quantity" placeholder="initial stock quantity" required><br><br>
        <label for="date">Expiry date: </label><input type="date" name="date" id="date" required><br><br>
        <button type="submit">Add medecine</button>
    </form>
    <hr>
    <h3>medecine Inventory</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>NAME</th>
            <th>CATEGORY</th>
            <th>PRICE</th>
            <th>STOCK</th>
            <th>EXPIRY-DATE</th>
            <th>ACTION</th>
        </tr>
        <?php while($med_row = mysqli_fetch_assoc($med_result)): ?>
        <tr>
            <td><?php echo $med_row['id'] ?></td>
            <td><?php echo htmlspecialchars($med_row['name']) ?></td>
            <td><?php echo htmlspecialchars($med_row['category_name']) ?></td>
            <td><?php echo $med_row['price'] ?></td>
            <td><?php echo $med_row['stock_quantity'] ?></td>
            <td><?php echo $med_row['expiry_date'] ?></td>
            <td>
                <a href="edit.php?id=<?php echo $med_row['id']; ?>">Edit</a>
                <a href="delete.php?id=<?php echo $med_row['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>