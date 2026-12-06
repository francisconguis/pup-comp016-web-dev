<?php
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "security_lab";

// Create connection using mysqli
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
