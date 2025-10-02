<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['doctor_id'])) {
    // If not logged in, redirect to login page
    header('Location: index.php');
    exit();
}

// Ensure the doctor’s username is available in the session
$doctorUsername = isset($_SESSION['Username']) ? $_SESSION['Username'] : 'Doctor';
?>
