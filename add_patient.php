<?php
include('includes/config.php');

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $national_id = mysqli_real_escape_string($conn, $_POST['national_id']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);

    // Check if email already exists in the database
    $emailCheckQuery = "SELECT id FROM patients WHERE email = '$email'";
    $emailCheckResult = mysqli_query($conn, $emailCheckQuery);

    if (mysqli_num_rows($emailCheckResult) > 0) {
        // If email already exists, show an alert
        echo "<script>
                alert('Error: The email address is already registered.');
                window.location.href = 'patient.php'; 
              </script>";
    } else {
        // Fetch the next auto-increment ID for generating patient_id
        $query = "SHOW TABLE STATUS LIKE 'patients'";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        $nextId = $row['Auto_increment'];

        // Generate the custom patient ID
        $patient_id = "PENDHC" . str_pad($nextId, 3, '0', STR_PAD_LEFT) . "H2";

        // Prepare the SQL query to insert data into the patients table
        $query = "INSERT INTO patients (patient_id, name, email, phone, national_id, dob) 
                  VALUES ('$patient_id', '$name', '$email', '$phone', '$national_id', '$dob')";

        if (mysqli_query($conn, $query)) {
            $mail = new PHPMailer(true); 

            try {
                // SMTP server configuration
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; 
                $mail->SMTPAuth = true;
                $mail->Username = 'narutoobayo@gmail.com'; 
                $mail->Password = 'iymj ertz lhdd skii'; 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587; 

                // Email content
                $mail->setFrom('narutoobayo@gmail.com', 'Penda Health Care');
                $mail->addAddress($email, $name); 
                $mail->Subject = 'Welcome to Penda Health Care Center';
                $mail->Body = "Dear $name,\n\nWelcome to Penda Health Care Center! Your Patient ID is $patient_id. "
                            . "We are committed to providing you with the best healthcare services.\n\n"
                            . "Thank you for choosing us.\n\nBest regards,\nPenda Health Care Team";

                // Send the email
                $mail->send();

                // Success message
                echo "<script>
                        alert('Patient added successfully! A welcome email has been sent.');
                        window.location.href = 'patient.php'; // Redirect to patient page
                      </script>";
            } catch (Exception $e) {
                // Error sending email
                echo "<script>
                        alert('Patient added successfully! However, the email could not be sent. Error: {$mail->ErrorInfo}');
                        window.location.href = 'patient.php'; // Redirect to patient page
                      </script>";
            }
        } else {
            // Error message for database insertion
            echo "<script>
                    alert('Error: Could not add patient. Please try again.');
                    window.location.href = 'patient.php'; // Redirect back to form
                  </script>";
        }
    }
}

// Close the database connection
mysqli_close($conn);
?>
