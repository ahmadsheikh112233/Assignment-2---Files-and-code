<?php
include('db.php');
session_start();

if(!isset($_SESSION['royal_admin'])) { header("Location: login.php"); exit(); }

if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM cars WHERE id=$id");
    header("Location: dashboard.php");
}

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_car'])) {
    $model = mysqli_real_escape_string($conn, $_POST['model_name']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $rate = doubleval($_POST['daily_rate']);
    $cat = mysqli_real_escape_string($conn, $_POST['category']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    $conn->query("INSERT INTO cars (model_name, brand, daily_rate, category, description) VALUES ('$model', '$brand', $rate, '$cat', '$desc')");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Royal Operations Desk</title>
    <link rel="stylesheet" href="style_2.css">
</head>
<body>
<header>
    <h1>ROYAL DESK MANAGEMENT</h1>
    <p>Logged in: <?php echo $_SESSION['royal_admin']; ?> | <a href="logout.php" style="color:#ff5555;">Sever Access</a></p>
</header>
<div class="container">
    <div style="background-color: #111; padding: 20px; border: 1px solid #e5c158; margin-bottom: 40px;">
        <h3>Induct New Royal Fleet Asset</h3>
        <form method="POST" action="">
            <div class="form-group"><label>Brand Group</label><input type="text" name="brand" required></div>
            <div class="form-group"><label>Variant Designation</label><input type="text" name="model_name" required></div>
            <div class="form-group"><label>Daily Charge (PKR)</label><input type="number" step="0.01" name="daily_rate" required></div>
            <div class="form-group"><label>Fleet Category</label><input type="text" name="category" required></div>
            <div class="form-group"><label>Specifications Description</label><textarea name="description" rows="3" required></textarea></div>
            <input type="submit" name="add_car" value="Commission Fleet Asset" class="btn">
        </form>
    </div>

    <h3>Active Sovereign Fleet Ledger</h3>
    <table>
        <thead>
            <tr><th>ID</th><th>Asset</th><th>Operational Rate</th><th>Status</th><th>Execution</th></tr>
        </thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM cars");
            while($row = $res->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['brand']." ".$row['model_name']."</td>";
                echo "<td>PKR ".number_format($row['daily_rate'],2)."</td>";
                echo "<td>".$row['status']."</td>";
                echo "<td>
                        <a href='edit.php?id=".$row['id']."' class='btn' style='padding:5px 10px; width:auto;'>Modify</a> 
                        <a href='dashboard.php?delete=".$row['id']."' class='btn btn-danger' style='padding:5px 10px; width:auto;' onclick='return confirm(\"Are you sure?\")'>Purge</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>