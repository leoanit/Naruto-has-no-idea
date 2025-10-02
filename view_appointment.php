<?php
include('includes/auth.php');
include('includes/config.php');

// Fetch the appointment details based on the ID passed
$appointment_id = $_GET['id'];
$query = "SELECT a.id, p.name AS patient_name, p.email AS patient_email, a.subject, a.content, a.appointment_date, a.status 
          FROM appointments a
          JOIN patients p ON p.email = a.email
          WHERE a.id = '$appointment_id'";
$result = mysqli_query($conn, $query);
$appointment = mysqli_fetch_assoc($result);

if (!$appointment) {
    echo "Appointment not found.";
    exit;
}

// Format the contents before they are displayed
$appointment['patient_name'] = htmlspecialchars($appointment['patient_name']);
$appointment['patient_email'] = htmlspecialchars($appointment['patient_email']);
$appointment['subject'] = htmlspecialchars($appointment['subject']);
$allowed_tags = '<table><tr><td>';
$appointment['content'] = strip_tags($appointment['content'], $allowed_tags);
$appointment['content'] = html_entity_decode($appointment['content']);
$appointment['appointment_date'] = date("Y-m-d H:i:s", strtotime($appointment['appointment_date']));
$appointment['status'] = ucfirst($appointment['status']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Details</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/appointments.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include('includes/sidebarmenu.php'); ?>

    <!-- Main Content -->
    <div class="content">
        <!-- Header -->
        <?php include('includes/header.php'); ?>

        <!-- Appointment Details -->
        <div class="appointment-details-container">
            <h2>Appointment Details</h2>
            <div class="appointment-detail">
            <label>Patient Name:</label>
            <span><?php echo htmlspecialchars($appointment['patient_name']); ?></span>
            </div>
            <div class="appointment-detail">
            <label>Patient Email:</label>
            <span><?php echo htmlspecialchars($appointment['patient_email']); ?></span>
            </div>
            <div class="appointment-detail">
            <label>Subject:</label>
            <span><?php echo htmlspecialchars($appointment['subject']); ?></span>
            </div>
            <div class="appointment-detail">
            <label>Content:</label>
            <span><?php echo htmlspecialchars($appointment['content']); ?></span>
            </div>
            <div class="appointment-detail">
            <label>Appointment Date:</label>
            <span><?php echo date("Y-m-d H:i:s", strtotime($appointment['appointment_date'])); ?></span>
            </div>
            <div class="appointment-detail">
            <label>Status:</label>
            <span><?php echo ucfirst($appointment['status']); ?></span>
            </div>
            <div class="appointment-detail">
            <a href="appointments.php" class="btn">Back to Appointments</a>
            </div>
        </div>
        <style>
            .appointment-details-container {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: auto;
            margin-top: 30px;
            }
            .appointment-details-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            }
            .appointment-detail {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
            }
            .appointment-detail label {
            font-weight: bold;
            color: #555;
            }
            .appointment-detail span {
            color: #777;
            }
            .appointment-detail:last-child {
            border-bottom: none;
            }
            .btn {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            font-size: 16px;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            }
            .btn:hover {
            background-color: #0056b3;
            }
        </style>
    </div>
</body>
</html>
