<?php
include('includes/auth.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <title>Penda Doctor's Dashboard - Upcoming Appointments</title>
    <link rel="stylesheet" href="css/appointments.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include('includes/sidebarmenu.php'); ?>

    <!-- Main Content -->
    <div class="content">
        <!-- Header -->
        <?php include('includes/header.php'); ?>

        <!-- Appointments Table -->
        <div class="appointments-container">
            <h2>Upcoming Appointments</h2>
            <table>
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Patient Id</th>
                        <th>Appointment Date</th>
                        <th>Notes</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php include('includes/fetch_appointments.php'); ?> 
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
