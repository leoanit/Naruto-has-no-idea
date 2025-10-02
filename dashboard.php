<?php
// Include database connection
include('includes/config.php');
include('includes/auth.php');

// Query to count total number of patients
$patientQuery = "SELECT COUNT(*) as total_patients FROM patients";
$patientResult = mysqli_query($conn, $patientQuery);
$patientData = mysqli_fetch_assoc($patientResult);
$totalPatients = $patientData['total_patients'];

// Query to count appointments for today
$today = date('Y-m-d'); // Get today's date
$appointmentQuery = "SELECT COUNT(*) as total_appointments FROM appointments WHERE DATE(appointment_date) = '$today'";
$appointmentResult = mysqli_query($conn, $appointmentQuery);
$appointmentData = mysqli_fetch_assoc($appointmentResult);
$totalAppointments = $appointmentData['total_appointments'];

// Leave Alerts as placeholder since alerts aren't implemented yet
$totalAlerts = 3; // Placeholder for alerts

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Penda Doctor's Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include('includes/sidebarmenu.php'); ?>

    <!-- Main Content -->
    <div class="content">
        <?php include('includes/header.php'); ?>
        <div class="stats">
            <div class="card">
                <h3>Total Patients</h3>
                <p><?php echo $totalPatients; ?> patients</p>
            </div>
            <div class="card">
                <h3>Alerts</h3>
                <p><?php echo $totalAlerts; ?> messages</p>
            </div>
            <div class="card">
                <h3>Appointments Today</h3>
                <p><?php echo $totalAppointments; ?> appointments</p>
            </div>
        </div>
    </div>
</body>
</html>
