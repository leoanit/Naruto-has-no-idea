<?php
// Include database connection
include('includes/config.php');

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if the email exists in the database
    $query = "SELECT * FROM doctors WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Generate a random reset token
        $resetToken = bin2hex(random_bytes(16));

        // Set the expiry time for the token (1 hour from now)
        $expiryTime = date('Y-m-d H:i:s', time() + 3600);

        // Update the reset token and expiry time in the database
        $updateQuery = "UPDATE doctors SET reset_token = '$resetToken', reset_token_expiry = '$expiryTime' WHERE email = '$email'";
        mysqli_query($conn, $updateQuery);

        // Create the password reset link
        $resetLink = "https://localhost/doc/reset_password.php?token=" . $resetToken;

        // Send the password reset link via email using PHPMailer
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
            $mail->addAddress($email); 
            $mail->Subject = 'Password Reset Request';
            $mail->isHTML(true);
            $mail->Body = "
                <html>
                <head>
                    <style>
                        .btn {
                            display: inline-block;
                            padding: 10px 20px;
                            font-size: 16px;
                            color: #ffffff;
                            background-color: #007bff;
                            text-decoration: none;
                            border-radius: 5px;
                            margin: 20px 0;
                        }
                        .container {
                            text-align: center;
                            padding: 20px;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <p>Hello,</p>
                        <p>To reset your password, please click the following link:</p>
                        <a href='" . $resetLink . "' class='btn'>Reset Password</a>
                    </div>
                </body>
                </html>";

            // Send the email
            $mail->send();

            // Success message
            echo "<script>
                    alert('Password reset link sent to your email.');
                    window.location.href = 'index.php';
                  </script>";
        } catch (Exception $e) {
            // Error sending email
            echo "<script>
                    alert('Error sending email: {$mail->ErrorInfo}');
                    window.location.href = 'forgot_password.php'; 
                  </script>";
        }
    } else {
        // Email not found
        echo "<script>
                alert('Email not found!');
                window.location.href = 'forgot_password.php'; 
              </script>";
    }
}

// Close the database connection
mysqli_close($conn);
?>
