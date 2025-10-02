<?php
// Include database connection
include('includes/config.php');

// Check if form data is received
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query to check if the user exists
    $query = "SELECT * FROM doctors WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Set session variables or redirect to the doctor dashboard
            session_start();
            $_SESSION['doctor_id'] = $user['id'];
            $_SESSION['Username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            echo "<script>window.location.href = 'dashboard.php';</script>"; 
        } else {
            echo "<script>alert('Invalid username or password!');</script>";
            echo "<script>window.location.href = 'index.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid username or password!');</script>";
        echo "<script>window.location.href = 'index.php';</script>";
    }
}

// Close the database connection
mysqli_close($conn);
?>
