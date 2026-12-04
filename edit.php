<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'staff')) {
    header("Location: login.php");
    exit();
}
require "connect.php";
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM medicines WHERE id = ?";
    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt,"i",$id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $med = mysqli_fetch_assoc($result);
}
$cat_list = mysqli_query($connect, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit medecine</title>
</head>
<body>
    <h1>Edit medecine</h1>
    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?php echo $med['id'];?>">
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($med['name']); ?>"><br><br>
        <select name="cat_id" id="cat_id" required>
            <option value="">----select category</option>
            <?php while($cat = mysqli_fetch_assoc($cat_list)): ?>
            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name'] ?></option>
            <?php endwhile; ?>
        </select><br><br>
        <input type="number" name="price" id="price" step="0.01" value="<?php echo $cat['price']; ?>" required><br><br>
        <input type="number" name="quantity" id="quantity" value="<?php echo $cat['stock_quantity']; ?>" required><br><br>
        <label for="date">Expiry date: </label><input type="date" name="date" id="date" value="<?php echo $cat['expiry_date']; ?>" required>
        <button type="submit">Save</button>
    </form>
</body>
</html>