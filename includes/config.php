<?php
// Database configuration
$servername = "localhost"; 
$username = "root";       
$password = ""; 
$dbname = "prenatal"; 

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Uncomment this for testing the connection
// echo "Connected successfully";
?>
