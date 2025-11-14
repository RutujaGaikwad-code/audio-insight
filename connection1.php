<?php
$host = "localhost"; 
$dbUsername = "root";
$dbPassword = ""; // Leave it empty if no password is set in XAMPP
$dbName = "appointment_scheduler"; 

// Create a connection
//$conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);
$conn = new mysqli($host, $dbUsername, $dbPassword, $dbName, 3306);
// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
session_start();
?>
