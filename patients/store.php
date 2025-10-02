<?php
include '../includes/config.php';
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check if the appointment_id and email are provided
if (isset($_GET['appointment_id'], $_GET['email'])) {
    $appointment_id = $_GET['appointment_id'];
    $email = $_GET['email'];

    // Query to get appointment details including doctor's email and patient details
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ? AND email = ?");
    $stmt->bind_param("is", $appointment_id, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $appointment = $result->fetch_assoc();
        $doctorEmail = $appointment['doctor_email'];  // Assuming 'doctor_email' column exists
        $clientName = $appointment['name'];  // Assuming 'name' is the patient's name
        $appointmentDate = $appointment['appointment_date']; // Appointment date
        $patientEmail = $appointment['email']; // Patient's email, if you need to notify the patient as well

        // Update the appointment status to 'confirmed'
        $updateStmt = $conn->prepare("UPDATE appointments SET status = 'confirmed' WHERE id = ? AND email = ?");
        $updateStmt->bind_param("is", $appointment_id, $email);

        if ($updateStmt->execute()) {
            echo "Appointment confirmed successfully!";

            // Notify the doctor via email
            $subject = "New Appointment Confirmation for $clientName";
            $message = "
                <html>
                <body>
                    <h2>Appointment Confirmed</h2>
                    <p>Dear Doctor,</p>
                    <p>The appointment for <strong>$clientName</strong> has been confirmed for <strong>$appointmentDate</strong>.</p>
                    <p>Please update your schedule accordingly.</p>
                    <p>Thank you for your attention!</p>
                </body>
                </html>";

            // Send email to the doctor
            sendEmail($doctorEmail, $subject, $message);

            // Notify the patient via email (optional, if needed)
            $patientSubject = "Appointment Confirmation for $clientName";
            $patientMessage = "
                <html>
                <body>
                    <h2>Your Appointment is Confirmed</h2>
                    <p>Dear $clientName,</p>
                    <p>Your appointment has been successfully confirmed for <strong>$appointmentDate</strong>.</p>
                    <p>If you need to make any changes, please contact us at your earliest convenience.</p>
                    <p>Thank you for choosing Penda Health Care!</p>
                </body>
                </html>";

            // Send email to the patient (optional)
            sendEmail($patientEmail, $patientSubject, $patientMessage);

        } else {
            echo "Error confirming the appointment.";
        }
        $updateStmt->close();
    } else {
        echo "Appointment not found.";
    }
    $stmt->close();
}

// Function to send an email using PHPMailer
function sendEmail($to, $subject, $message)
{
    $mail = new PHPMailer(true);
    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'narutoobayo@gmail.com';  // Replace with your email
        $mail->Password = 'iymj ertz lhdd skii';   // Replace with your email password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Email content
        $mail->setFrom('narutoobayo@gmail.com', 'Penda Health Care');
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->isHTML(true);

        // Send the email
        $mail->send();
    } catch (Exception $e) {
        echo "Message could not be sent. Error: {$mail->ErrorInfo}";
    }
}
?>
