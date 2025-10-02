<?php
// Include database connection
include('includes/config.php');

// Check if the patient_id is set and is not empty
if (isset($_POST['id']) && !empty($_POST['id'])) {
    $patientId = mysqli_real_escape_string($conn, $_POST['id']);

    // Verify if the patient exists by checking for the patient_id
    $checkQuery = "SELECT id FROM patients WHERE id = '$patientId'";
    $checkResult = $conn->query($checkQuery);

    if ($checkResult && $checkResult->num_rows > 0) {
        // Prepare the DELETE query
        $deleteQuery = "DELETE FROM patients WHERE id = '$patientId'";

        // Check if deletion was successful
        if ($conn->query($deleteQuery) === TRUE) {
            // Re-sequence the IDs by updating the remaining records
            $resetIdQuery = "SET @id = 0; 
                             UPDATE patients SET id = (@id := @id + 1) ORDER BY id";
            if ($conn->query($resetIdQuery) === TRUE) {
                // Success - Redirect with alert
                echo "<script>
                        alert('Patient deleted successfully. The ID sequence has been updated.');
                        window.location.href = 'patient.php'; 
                      </script>";
            } else {
                // Error - If re-sequencing failed
                echo "<script>
                        alert('Error updating ID sequence: " . $conn->error . "');
                        window.location.href = 'patient.php'; 
                      </script>";
            }
        } else {
            // Error - Display error message for deletion failure
            echo "<script>
                    alert('Error deleting patient: " . $conn->error . "');
                    window.location.href = 'patient.php'; 
                  </script>";
        }
    } else {
        // Patient not found
        echo "<script>
                alert('Patient not found with ID: " . $patientId . "');
                window.location.href = 'patient.php'; 
              </script>";
    }
} else {
    // Error - No patient ID provided
    echo "<script>
            alert('Error: No patient ID provided.');
            window.location.href = 'patient.php';
          </script>";
}

// Close the database connection
$conn->close();
?>
