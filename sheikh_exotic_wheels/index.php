<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SHEIKH EXOTIC WHEELS | Fleet</title>
    <link rel="stylesheet" href="style_2.css">
</head>
<body>

<header>
    <h1>SHEIKH EXOTIC WHEELS</h1>
    <p>Bespoke Supercar & Hyper-Luxury Fleet Management</p>
    <nav>
        <a href="index.php" class="active">Royal Fleet</a> | 
        <a href="about.php">Our Legacy</a> | 
        <a href="contact.php">VIP Reservation</a> | 
        <a href="login.php" style="border: 1px solid #e5c158; padding: 3px 8px;">Royal Desk</a>
    </nav>
</header>

<div class="container">
    <h2 style="text-align: center; color: #fff;">SELECT YOUR CHOSEN STEED</h2>
    <hr style="border-color: #e5c158; width: 50px;">
    
    <div class="car-grid" style="margin-top: 30px;">
        <?php
        $result = $conn->query("SELECT * FROM cars WHERE status='Available'");
        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='car-card'>";
                echo "<span class='badge'>" . htmlspecialchars($row['category']) . "</span>";
                echo "<h3>" . htmlspecialchars($row['brand']) . " " . htmlspecialchars($row['model_name']) . "</h3>";
                echo "<p style='color:#888; font-size:14px;'>" . htmlspecialchars($row['description']) . "</p>";
                echo "<div class='price-tag'>PKR " . number_format($row['daily_rate'], 2) . " / Day</div>";
                echo "<a href='contact.php?car_id=".$row['id']."' class='btn'>Secure Booking</a>";
                echo "</div>";
            }
        } else {
            echo "<p style='text-align:center;'>The royal vault is currently fully deployed.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>