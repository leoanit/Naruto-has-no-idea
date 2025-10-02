<?php
include('includes/config.php');
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Fetch all reminders from the database that are due to be sent
$query = "SELECT r.patient_id, r.medication, r.reminder_date, r.reminder_time, r.frequency, p.email 
          FROM reminders r
          JOIN patients p ON r.patient_id = p.id
          WHERE r.reminder_date <= CURDATE() AND r.reminder_time <= CURTIME()";
          
$result = $conn->query($query);

// Loop through all reminders and send emails
while ($row = $result->fetch_assoc()) {
    // Call the function to send the reminder email
    sendReminderEmail($row['email'], $row['medication'], $row['reminder_date'], $row['reminder_time'], $row['frequency']);
}

/**
 * Function to send reminder email using PHPMailer
 */
function sendReminderEmail($patient_email, $medication, $reminder_date, $reminder_time, $frequency) {
    // Create a new PHPMailer instance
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
        $mail->Body    = "Dear patient, <br><br>This is a reminder to take your medication: <b>$medication</b>.<br><br>
                          <br><br>Best regards,<br>Your Healthcare Provider";

        // Send the email
        $mail->send();
        echo 'Reminder email has been sent.';
    } catch (Exception $e) {
        echo "Error sending email. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
