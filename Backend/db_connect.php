<?php
$servername = "localhost";
$username = "root";
$password = ""; // Leave empty if your MySQL root has no password
$dbname = "eco_point";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
