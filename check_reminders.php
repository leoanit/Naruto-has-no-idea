<?php
include('includes/config.php');
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Fetch reminders that need to be sent (check reminders for the current date and time)
$query = "SELECT r.id, r.patient_id, r.medication, r.reminder_date, r.reminder_time, r.frequency, r.emails_sent, r.last_email_sent, r.number_of_days, p.email 
          FROM reminders r
          JOIN patients p ON r.patient_id = p.id
          WHERE r.reminder_date <= CURDATE() AND r.reminder_time <= CURTIME()";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    // Check if the 24-hour period has passed and reset email count if needed
    if (has24HoursPassed($row['last_email_sent'])) {
        resetEmailCount($row['id']);
    }

    // Calculate how many more emails can be sent within the remaining number of days
    if ($row['emails_sent'] < 3 && $row['number_of_days'] > 0) {
        sendReminderEmail($row['email'], $row['medication'], $row['reminder_date'], $row['reminder_time'], $row['frequency'], $row['id'], $row['number_of_days']);
    } else {
        echo "Email limit reached or no more days left for this reminder.\n";
    }
}

/**
 * Function to check if 24 hours have passed since the last email was sent
 */
function has24HoursPassed($last_email_sent) {
    if ($last_email_sent === NULL) {
        return true; // If no email has been sent, it's safe to send
    }
    
    $current_time = new DateTime();
    $last_email_time = new DateTime($last_email_sent);
    
    // Calculate the difference between the current time and the last email sent time
    $interval = $current_time->diff($last_email_time);
    
    // Check if 24 hours have passed
    return $interval->h >= 24 || $interval->d > 0;
}

/**
 * Function to reset the email count in the database
 */
function resetEmailCount($reminder_id) {
    global $conn;
    
    $query = "UPDATE reminders SET emails_sent = 0, last_email_sent = NULL WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $reminder_id);
    $stmt->execute();
    $stmt->close();
}

/**
 * Function to send reminder email using PHPMailer
 */
function sendReminderEmail($patient_email, $medication, $reminder_date, $reminder_time, $frequency, $reminder_id, $number_of_days) {
    $mail = new PHPMailer(true);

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
        $mail->Body    = "<html>
                    <head>
                    <style>
                        body {
                        font-family: Arial, sans-serif;
                        line-height: 1.6;
                        }
                        .container {
                        padding: 20px;
                        border: 1px solid #ddd;
                        border-radius: 5px;
                        background-color: #f9f9f9;
                        }
                        .header {
                        font-size: 18px;
                        font-weight: bold;
                        margin-bottom: 10px;
                        }
                        .content {
                        margin-bottom: 20px;
                        }
                        .footer {
                        font-size: 14px;
                        color: #555;
                        }
                    </style>
                    </head>
                    <body>
                    <div class='container'>
                        <div class='header'>Medication Reminder</div>
                        <div class='content'>
                        Dear Patient,<br><br>
                        This is a friendly reminder to take your medication: <b>$medication</b>.<br><br>
                        Please ensure you follow the prescribed dosage and schedule.<br><br>
                        </div>
                        <div class='footer'>
                        Best regards,<br>
                        Your Healthcare Provider
                        </div>
                    </div>
                    </body>
                  </html>";

        // Send the email
        $mail->send();
        echo 'Reminder email has been sent.';

        // Update the reminder in the database
        updateEmailCount($reminder_id, $number_of_days);
    } catch (Exception $e) {
        echo "Error sending email. Mailer Error: {$mail->ErrorInfo}";
    }
}

/**
 * Function to update the email count and adjust the reminder date after sending an email
 */
function updateEmailCount($reminder_id, $number_of_days) {
    global $conn;
    
    // Decrease the remaining days
    $query = "UPDATE reminders SET emails_sent = emails_sent + 1, number_of_days = number_of_days - 1, reminder_date = DATE_ADD(reminder_date, INTERVAL 1 DAY), last_email_sent = NOW() WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $reminder_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
?>
