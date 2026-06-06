<?php 
include('db.php'); 
$msg = "";
$selected_car = isset($_GET['car_id']) ? $_GET['car_id'] : '';

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_booking'])) {
    $name = mysqli_real_escape_string($conn, $_POST['client_name']);
    $id_pass = mysqli_real_escape_string($conn, $_POST['passport_or_id']);
    $phone = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $days = intval($_POST['rental_days']);
    $car_id = !empty($_POST['car_id']) ? intval($_POST['car_id']) : 'NULL';
    
    $query = "INSERT INTO VIP_bookings (client_name, passport_or_id, contact_number, rental_days, car_id) 
              VALUES ('$name', '$id_pass', '$phone', $days, $car_id)";
              
    if($conn->query($query)) {
        if($car_id != 'NULL') {
            $conn->query("UPDATE cars SET status='Booked' WHERE id=$car_id");
        }
        $msg = "Salutations. Your VIP Concierge Request has been registered.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VIP Concierge | Sheikh Rentals</title>
    <link rel="stylesheet" href="style_2.css">
</head>
<body>
<header>
    <h1>VIP BOOKING CONCIERGE</h1>
    <nav><a href="index.php">Royal Fleet</a> | <a href="about.php">Our Legacy</a> | <a href="contact.php" class="active">VIP Reservation</a></nav>
</header>
<div class="container" style="max-width: 600px;">
    <h2>Concierge Intake Manifest</h2>
    <?php if($msg != "") echo "<p style='color: #e5c158;'>$msg</p>"; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label>Full Dignitary / Client Name</label>
            <input type="text" name="client_name" required>
        </div>
        <div class="form-group">
            <label>Passport / National ID Reference</label>
            <input type="text" name="passport_or_id" required>
        </div>
        <div class="form-group">
            <label>Secure Contact Line</label>
            <input type="text" name="contact_number" required>
        </div>
        <div class="form-group">
            <label>Rental Horizon Allocation (Days)</label>
            <input type="number" name="rental_days" min="1" required>
        </div>
        <div class="form-group">
            <label>Select Fleet Asset Target</label>
            <select name="car_id">
                <option value="">General Custom Transport Booking</option>
                <?php 
                $fleet = $conn->query("SELECT id, brand, model_name FROM cars WHERE status='Available'");
                while($c = $fleet->fetch_assoc()) {
                    $selected = ($c['id'] == $selected_car) ? "selected" : "";
                    echo "<option value='".$c['id']."' $selected>".$c['brand']." ".$c['model_name']."</option>";
                }
                ?>
            </select>
        </div>
        <input type="submit" name="submit_booking" value="Dispatch Fleet Allocation" class="btn">
    </form>
</div>
</body>
</html>