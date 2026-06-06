<?php
include('db.php');
session_start();
if(!isset($_SESSION['royal_admin'])) { header("Location: login.php"); exit(); }

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM cars WHERE id=$id");
$car = $result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_car'])) {
    $model = mysqli_real_escape_string($conn, $_POST['model_name']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $rate = doubleval($_POST['daily_rate']);
    $cat = mysqli_real_escape_string($conn, $_POST['category']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $conn->query("UPDATE cars SET model_name='$model', brand='$brand', daily_rate=$rate, category='$cat', description='$desc', status='$status' WHERE id=$id");
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Fleet Configuration</title>
    <link rel="stylesheet" href="style_2.css">
</head>
<body>
<div class="container" style="max-width: 600px; margin-top: 50px;">
    <h2>Modify Fleet Asset Coordinates</h2>
    <form method="POST" action="">
        <div class="form-group"><label>Brand Group</label><input type="text" name="brand" value="<?php echo htmlspecialchars($car['brand']); ?>" required></div>
        <div class="form-group"><label>Model Variant</label><input type="text" name="model_name" value="<?php echo htmlspecialchars($car['model_name']); ?>" required></div>
        <div class="form-group"><label>Daily Charge</label><input type="number" step="0.01" name="daily_rate" value="<?php echo $car['daily_rate']; ?>" required></div>
        <div class="form-group"><label>Category Tag</label><input type="text" name="category" value="<?php echo htmlspecialchars($car['category']); ?>" required></div>
        <div class="form-group">
            <label>Deployment Status</label>
            <select name="status">
                <option value="Available" <?php if($car['status']=='Available') echo 'selected'; ?>>Available</option>
                <option value="Booked" <?php if($car['status']=='Booked') echo 'selected'; ?>>Booked</option>
            </select>
        </div>
        <div class="form-group"><label>Specs Description</label><textarea name="description" rows="4" required><?php echo htmlspecialchars($car['description']); ?></textarea></div>
        <input type="submit" name="update_car" value="Apply Asset Corrections" class="btn">
        <a href="dashboard.php" style="color: #666; margin-left:15px; text-decoration:none;">Abort</a>
    </form>
</div>
</body>
</html>