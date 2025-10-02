<?php
// Include database connection
include('includes/config.php');

// Check if form data is received
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirmPassword = mysqli_real_escape_string($conn, $_POST['confirm-password']);

    // Check if passwords match
    if ($password != $confirmPassword) {
        echo "<script>alert('Passwords do not match!');</script>";
        exit();
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if username or email already exists
    $checkQuery = "SELECT * FROM doctors WHERE username = '$username' OR email = '$email'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('Username or email already exists!');</script>";
    } else {
        // Insert new doctor into the database
        $query = "INSERT INTO doctors (username, email, password) VALUES ('$username', '$email', '$hashedPassword')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Doctor account created successfully!'); window.location.href = 'index.php#login-form';</script>";
        } else {
            echo "<script>alert('Error creating account. Please try again.');</script>";
        }
    }
}

// Close the database connection
mysqli_close($conn);
?>
