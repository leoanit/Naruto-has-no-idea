<?php
// Include database connection
include('includes/config.php');

// Check if token is provided
if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);

    // Fetch the user with the given token and check if the token is valid
    $query = "SELECT * FROM doctors WHERE reset_token = '$token'"; // AND reset_token_expiry > DATE_ADD(NOW(), INTERVAL 15 MINUTE)";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $password = mysqli_real_escape_string($conn, $_POST['password']);
            $confirmPassword = mysqli_real_escape_string($conn, $_POST['confirm-password']);

            if ($password != $confirmPassword) {
                echo "<script>alert('Passwords do not match!');</script>";
            } else {
                // Hash the new password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Update the password and clear the reset token and expiry time
                $updateQuery = "UPDATE doctors SET password = '$hashedPassword', reset_token = NULL, reset_token_expiry = NULL WHERE reset_token = '$token'";
                if (mysqli_query($conn, $updateQuery)) {
                    echo "<script>alert('Your password has been updated.'); window.location.href = 'index.php';</script>";
                } else {
                    echo "<script>alert('Error updating password. Please try again.');</script>";
                }
            }
        }
    } else {
        echo "<script>alert('Invalid or expired reset token.'); window.location.href = 'index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penda Health Care - Reset Password</title>
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>
    <main class="main-container">
        <div class="overlay"></div>
        <div class="form-container">
            <div class="form-box">
                <h2>Reset Password</h2>
                <form action="reset_password.php?token=<?php echo $token; ?>" method="POST">
                    <input type="password" name="password" placeholder="Enter new password" required>
                    <input type="password" name="confirm-password" placeholder="Confirm password" required>
                    <button type="submit">Reset Password</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
