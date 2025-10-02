<?php

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
// Include database connection
require '../includes/config.php';

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rescheduleToken = $_POST['reschedule_token'];
    $newDate = $_POST['new_date'];

    // Validate inputs
    if (empty($rescheduleToken) || empty($newDate)) {
        die("Invalid input.");
    }

    // Check if the token exists and fetch the appointment
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE reschedule_token = ?");
    $stmt->bind_param("s", $rescheduleToken);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Invalid or expired token.");
    }

    $appointment = $result->fetch_assoc();

    // Update the appointment date
    $stmt = $conn->prepare("UPDATE appointments SET appointment_date = ?, status = 'rescheduled' WHERE reschedule_token = ?");
    $stmt->bind_param("ss", $newDate, $rescheduleToken);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment rescheduled successfully!');</script>";
        echo "<script>window.location.href = '../index.php';</script>";

        // Notify the patient via email
        $email = $appointment['email'];
        $subject = "Your Appointment has been Rescheduled";
        $message = "
            <html>
            <body style=\"font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\">
                <div style=\"max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);\">
                    <h2 style=\"color: #333333;\">Appointment Rescheduled</h2>
                    <p style=\"color: #555555;\">Dear patient,</p>
                    <p style=\"color: #555555;\">Your appointment has been successfully rescheduled to <strong style=\"color: #333333;\">$newDate</strong>.</p>
                    <p style=\"color: #555555;\">Thank you for choosing our services!</p>
                </div>
            </body>
            </html>";

        sendEmail($email, $subject, $message);

        // Notify the admin 
        sendEmail("narutoobayo7@gmail.com", "Appointment Rescheduled", "Appointment for $email rescheduled to $newDate.");

        header("Location: ../index.php");
    } else {
        echo "<script>alert('Error rescheduling the appointment.');</script>";
    }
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
        $mail->Username = 'narutoobayo@gmail.com';
        $mail->Password = 'iymj ertz lhdd skii';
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
