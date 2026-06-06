<?php
include('db.php');
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if ($password === $user['password']) {
            $_SESSION['royal_admin'] = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Unauthorized Passkey Mismatch.";
        }
    } else {
        $error = "Identified Admin Profile Absent.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Royal Desk Login</title>
    <link rel="stylesheet" href="style_2.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-box { border: 2px solid #e5c158; padding: 40px; background-color: #111; text-align: center; width: 320px; }
        .error { color: #ff5555; margin-bottom: 15px; font-size: 14px; }
    </style>
</head>
<body>
<div class="login-box">
    <h2>SHEIKH CONTROL</h2>
    <p style="color:#666; font-size:11px; letter-spacing:2px;">ROYAL OPERATIONS PLATFORM</p>
    <hr style="border-color: #e5c158;">
    <?php if($error != "") echo "<div class='error'>$error</div>"; ?>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Royal Operational KeyID" required><br>
        <input type="password" name="password" placeholder="Access Passphrase" required><br><br>
        <input type="submit" value="Authenticate Verification" class="btn">
    </form>
</div>
</body>
</html>