<?php
include('includes/config.php');

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $patient_id = $_POST['patient_id'];
    $diagnosis = $_POST['diagnosis'];
    $treatment = $_POST['treatment'];
    $doctor_notes = $_POST['doctor_notes'];
    $date = $_POST['date'];

    // SQL query to insert treatment into medical_history table
    $query = "INSERT INTO medical_history (patient_id, diagnosis, treatment, doctor_notes, date) 
              VALUES (?, ?, ?, ?, ?)";

    // Prepare and bind the query
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issss", $patient_id, $diagnosis, $treatment, $doctor_notes, $date);

    // Execute query
    if ($stmt->execute()) {
        echo "<script>alert('Treatment successfully added!');</script>";
        echo "<script>window.location.href='view-treatments.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
        echo "<script>window.location.href='add-treatment.php';</script>";
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
