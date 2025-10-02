<?php
require '../includes/config.php';

// Check if the token is provided in the URL
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Query to get appointment details using the token
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE token = ?");
    $stmt->bind_param("s", $token); 
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $appointment = $result->fetch_assoc();
        $appointmentDate = $appointment['appointment_date']; 

        // Update the appointment status to 'confirmed'
        $updateStmt = $conn->prepare("UPDATE appointments SET status = 'confirmed' WHERE token = ?");
        $updateStmt->bind_param("s", $token);

        if ($updateStmt->execute()) {
            // Display a confirmation message on the page using JavaScript alert
            echo "<script>
                    alert('Appointment confirmed for $appointmentDate');
                    window.location.href = '../index.php'; 
                  </script>";
        } else {
            echo "<script>
                    alert('Error confirming the appointment');
                    window.location.href = '../index.php'; 
                  </script>";
        }
        $updateStmt->close();
    } else {
        echo "<script>
                alert('Appointment not found');
                window.location.href = '../index.php'; 
              </script>";
    }
    $stmt->close();
} else {
    echo "<script>
            alert('No token provided');
            window.location.href = '../index.php'; 
          </script>";
}
?>
