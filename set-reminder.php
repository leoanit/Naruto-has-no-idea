<?php
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include('includes/config.php');

// Start output buffering
ob_start();

// Check if the reminder form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $patient_id = $_POST['patient_id'];
    $medication = $_POST['medication'];
    $reminder_date = $_POST['reminderDate'];
    $reminder_time = $_POST['reminderTime'];
    $frequency = $_POST['frequency'];
    $numberOfDays = $_POST['numberOfDays'];

    // SQL query to insert reminder into database
    $query = "INSERT INTO reminders (patient_id, medication, reminder_date, reminder_time, frequency) 
              VALUES (?, ?, ?, ?, ?)";

    // Prepare and bind the query
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issss", $patient_id, $medication, $reminder_date, $reminder_time, $frequency);

    // Execute the query
    if ($stmt->execute()) {
        // Fetch the patient's email
        $patient_query = "SELECT email FROM patients WHERE id = ?";
        $patient_stmt = $conn->prepare($patient_query);
        $patient_stmt->bind_param("i", $patient_id);
        $patient_stmt->execute();
        $patient_result = $patient_stmt->get_result();
        $patient_data = $patient_result->fetch_assoc();
        $patient_email = $patient_data['email'];

        // Send email reminder
        sendReminderEmail($patient_email, $medication, $reminder_date, $reminder_time, $frequency, $numberOfDays);

        // JavaScript for success alert and redirection
        echo "<script>
            alert('Reminder successfully set!');
            window.location.href = 'medical-history.php'; 
             </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Flush the output buffer
ob_end_flush();
?>


/**
 * Function to send reminder email using PHPMailer
 */
function sendReminderEmail($patient_email, $medication, $reminder_date, $reminder_time, $frequency, $numberOfDays) {
    // Create a new PHPMailer instance
    $mail = new PHPMailer(true);

    // Frequency mapping to milliseconds
    $frequencyInterval = 0;
    switch ($frequency) {
        case '30_sec':
            $frequencyInterval = 30 * 1000;  // 30 seconds
            break;
        case '1_min':
            $frequencyInterval = 60 * 1000;  // 1 minute
            break;
        case '2_min':
            $frequencyInterval = 2 * 60 * 1000;  // 2 minutes
            break;
        case '4_min':
            $frequencyInterval = 4 * 60 * 1000;  // 4 minutes
            break;
        default:
            $frequencyInterval = 60 * 1000;  // default to 1 minute
    }

    // Loop to send reminder emails for the specified number of days
    for ($i = 0; $i < $numberOfDays; $i++) {
        // Create a date object for the reminder date
        $reminderDateTime = new DateTime("$reminder_date $reminder_time");

        // Adjust the reminder date to the correct day
        $reminderDateTime->modify("+$i day");

        // Get the timestamp for the reminder
        $reminderTimestamp = $reminderDateTime->getTimestamp();

        // Wait for the calculated time
        $timeToWait = $reminderTimestamp - time();

        if ($timeToWait > 0) {
            // Send the email after the calculated time interval
            sleep($timeToWait);  // Sleep until the reminder time is due

            try {
                //Server settings
                $mail->isSMTP();                                           
                $mail->Host = 'smtp.gmail.com';                          
                $mail->SMTPAuth = true;                                       
                $mail->Username = 'narutoobayo@gmail.com';                    
                $mail->Password = 'iymj ertz lhdd skii';                     
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;          
                $mail->Port = 587;                                            

                //Recipients
                $mail->setFrom('narutoobayo@gmail.com', 'Penda Health Care');
                $mail->addAddress($patient_email);                             

                // Content
                $mail->isHTML(true);                                          
                $mail->Subject = 'Medication Reminder';
                $mail->Body    = "
                <html>
                <head>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            line-height: 1.6;
                        }
                        .container {
                            width: 80%;
                            margin: 0 auto;
                            padding: 20px;
                            border: 1px solid #ddd;
                            border-radius: 10px;
                            background-color: #f9f9f9;
                        }
                        .header {
                            text-align: center;
                            padding-bottom: 20px;
                        }
                        .content {
                            padding: 20px;
                        }
                        .footer {
                            text-align: center;
                            padding-top: 20px;
                            font-size: 0.9em;
                            color: #777;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2>Medication Reminder</h2>
                        </div>
                        <div class='content'>
                            <p>Dear Patient,</p>
                            <p>This is a friendly reminder to take your medication: <b>$medication</b>.</p>
                            <p>Please ensure you take it as prescribed by your healthcare provider.</p>
                        </div>
                        <div class='footer'>
                            <p>Best regards,<br>Your Healthcare Provider</p>
                        </div>
                    </div>
                </body>
                </html>";

                // Send the email
                $mail->send();
                echo "Reminder email for $medication has been sent.<br>";
            } catch (Exception $e) {
                echo "Error sending email. Mailer Error: {$mail->ErrorInfo}";
            }
        }
    }
}
?>
