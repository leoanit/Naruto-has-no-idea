<?php
// Include the database connection
include('includes/config.php');

// Fetch upcoming appointments
$query = "SELECT a.id, p.name AS patient_name, p.patient_id, a.appointment_date, a.subject, a.status
          FROM appointments a 
          JOIN patients p ON p.email = a.email
          WHERE a.appointment_date >= NOW() 
          ORDER BY a.appointment_date ASC";

$result = $conn->query($query); 

// Check if the query returns any results
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "
        <tr>
            <td>{$row['patient_name']}</td>
            <td>{$row['patient_id']}</td>
            <td>" . date('Y-m-d', strtotime($row['appointment_date'])) . "</td>
            <td>{$row['subject']}</td>
            <td>{$row['status']}</td>
            <td><a href='view_appointment.php?id={$row['id']}'>View</a></td>
        </tr>";
    }
} else {
    // Display a message if no appointments are found
    echo "<tr><td colspan='4' style='text-align: center;'>No upcoming appointments</td></tr>";
}

// Close the database connection
$conn->close();
?>
