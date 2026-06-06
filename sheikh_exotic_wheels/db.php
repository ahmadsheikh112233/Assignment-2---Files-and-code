<?php
$host = "fdb1032.awardspace.net";
$username = "4765921_sheikh";
$password = "?f:D@%Oo7CQ8n1f#";
$dbname = "4765921_sheikh";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Royal Database Link Failed: " . $conn->connect_error);
}
?>