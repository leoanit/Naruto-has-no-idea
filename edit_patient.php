<?php
// Include config file to connect to the database
include('includes/config.php');

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $nationalId = $_POST['national_id'];
    $dob = $_POST['dob'];

    // Update the patient's information
    $query = "UPDATE patients SET name = ?, email = ?, phone = ?, national_id = ?, dob = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssi", $name, $email, $phone, $nationalId, $dob, $id);

    if ($stmt->execute()) {
        echo "<script>
            alert('Patient updated successfully!');
            window.location.href = 'patient.php'; // Change this to the desired redirect URL
        </script>";
    } else {
        echo "<script>
            alert('Error updating patient: " . $conn->error . "');
            window.location.href = 'patient.php'; // Change this to the desired redirect URL
        </script>";
    }
    $stmt->close();

}

// Close the database connection
$conn->close();
?>
