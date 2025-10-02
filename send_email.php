<?php
// Include database connection and PHPMailer
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'includes/config.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $appointment_date = $_POST['appointment_date'];
    $content = $_POST['content'];

    // Check if email exists in the patients table
    $stmt = $conn->prepare("SELECT * FROM patients WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Email exists, fetch patient name
        $patient = $result->fetch_assoc();
        $patientName = $patient['name'];

        // Generate a unique token for confirmation
        $token = bin2hex(random_bytes(16)); // 32-character unique token

        // Generate a unique token for rescheduling
        $rescheduleToken = bin2hex(random_bytes(16)); // 32-character unique token

        // Insert the appointment details into the database
        $stmt = $conn->prepare("INSERT INTO appointments (email, subject, appointment_date, content, token, reschedule_token, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("ssssss", $email, $subject, $appointment_date, $content, $token, $rescheduleToken);

        if ($stmt->execute()) {
            // Get the inserted appointment ID
            $appointmentId = $stmt->insert_id;

            // Generate confirmation and reschedule links
            $confirmationUrl = "http://localhost/doc/patients/confirm_appointment.php?token=$token";
            $rescheduleLink = "http://localhost/doc/patients/reschedule.php?reschedule_token=$rescheduleToken";

            // Create the personalized HTML email content for the patient
            $personalizedContentPatient = "
            <html>
                <head>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            color: #333;
                            line-height: 1.6;
                            margin: 20px;
                        }
                        h2 {
                            color: #4CAF50;
                        }
                        .content {
                            background-color: #f9f9f9;
                            padding: 15px;
                            border-radius: 5px;
                            margin-top: 15px;
                        }
                        .appointment-details {
                            margin-top: 10px;
                            padding: 10px;
                            background-color: #f2f2f2;
                            border: 1px solid #ddd;
                            border-radius: 5px;
                        }
                        .footer {
                            margin-top: 20px;
                            font-size: 0.9rem;
                            color: #555;
                        }
                        .button {
                            display: inline-block;
                            padding: 10px 20px;
                            margin-top: 10px;
                            font-size: 1rem;
                            color: #fff;
                            background-color: #4CAF50;
                            text-decoration: none;
                            border-radius: 5px;
                        }
                        .button:hover {
                            background-color: #45a049;
                        }
                    </style>
                </head>
                <body>
                    <h2>Appointment Confirmation</h2>
                    <p>Dear $patientName,</p>
                    <p>This is a confirmation of your scheduled appointment. Below are the details:</p>
                    
                    <div class='appointment-details'>
                        <p><strong>Subject:</strong> $subject</p>
                        <p><strong>Appointment Date:</strong> $appointment_date</p>
                        <p><strong>Details:</strong><br>$content</p>
                    </div>
                    
                    <p>If you need to confirm your appointment, please use the link below:</p>
                    <a class='button' href='$confirmationUrl'>Confirm Appointment</a>

                    <p>If you need to reschedule, please use the link below:</p>
                    <a class='button' href='$rescheduleLink'>Reschedule Appointment</a>
                    
                    <p class='footer'>If you have any questions, feel free to contact us at any time.</p>
                    <p class='footer'>Thank you for choosing Penda Health Care!</p>
                </body>
            </html>";

            // Send email to the patient
            sendEmail($email, "Appointment Scheduled: $subject", $personalizedContentPatient);

            // Notify the doctor
            $doctorEmail = 'narutoobayo7@gmail.com';
            $personalizedContentDoctor = "
            <html>
                <body>
                    <h2>New Appointment Scheduled</h2>
                    <p>Details: You have a new appointment scheduled for $patientName on $appointment_date.</p>
                </body>
            </html>";
            sendEmail($doctorEmail, "New Appointment Scheduled: $subject", $personalizedContentDoctor);

            echo "<script>alert('Appointment Scheduled, Email Sent to Patient and Doctor!');</script>";
            header('Location: appointments.php');
        } else {
            echo "<script>alert('Error scheduling the appointment.');</script>";
            header('Location: appointments.php');
        }
        $stmt->close();
    } else {
        echo "<script>alert('This email is not registered in the system.');</script>";
        header('Location: appointments.php');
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
        echo "<script>alert('Message could not be sent. Error: {$mail->ErrorInfo}');</script>";
        header('Location: appointments.php');
    exit();
    }
}
?>
