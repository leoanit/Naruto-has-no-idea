<?php
include '../includes/config.php';

// Get the reschedule_token from the URL
if (!isset($_GET['reschedule_token'])) {
    die("Invalid access.");
}
$rescheduleToken = $_GET['reschedule_token'];

// Fetch the appointment details
$stmt = $conn->prepare("SELECT * FROM appointments WHERE reschedule_token = ?");
$stmt->bind_param("s", $rescheduleToken);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Invalid or expired token.");
}

$appointment = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reschedule Appointment</title>
    <link rel="stylesheet" href="../css/">
</head>
<body>
    <div class="main-container" style="background-image: url('../images/logo.jpg')">
        <div class="overlay"></div>
        <div class="form-container">
            <h2>Reschedule Appointment</h2>
            <p><strong>Current Appointment Date:</strong> <?php echo $appointment['appointment_date']; ?></p>
            <form id="rescheduleForm" action="process_reschedule.php" method="POST">
                <input type="hidden" name="reschedule_token" value="<?php echo $rescheduleToken; ?>">
                <label for="new_date">Select a New Appointment Date:</label>
                <input type="date" id="new_date" name="new_date" required>
                <button type="submit">Reschedule</button>
            </form>
        </div>
        <div class="loader" id="loader"></div>
    </div>

    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Penda Health Care</p>
        </div>
    </footer>

    <script>
        // Show loader when the form is submitted
        document.getElementById('rescheduleForm').addEventListener('submit', function(event) {
            // Show loader
            document.getElementById('loader').style.display = 'block';
            // Disable form submission for the loader to show
            setTimeout(function() {
                event.target.submit(); // You can change this if you want AJAX instead of regular form submission
            }, 1000); // Adjust the timeout as per your processing time
        });
    </script>
</body>
</html>
<style>
    /* General Reset and Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Roboto', sans-serif;
    background-color: #f4f7f6;
    color: #333;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* Main Container with Background */
.main-container {
    position: relative;
    height: 100vh;
    background-size: cover;
    background-position: center;
}

.overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5); 
}

/* Form Container */
.form-container {
    position: relative;
    width: 100%;
    max-width: 600px;
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
    padding: 40px;
    margin: 0 auto;
    z-index: 1;
    margin-top: 60px;
}

/* Header and Form Elements */
h2 {
    text-align: center;
    font-size: 28px;
    margin-bottom: 20px;
    color: #004d40;
    font-weight: 600;
}

p {
    text-align: center;
    font-size: 16px;
    margin-bottom: 30px;
    color: #555;
}

label {
    font-size: 16px;
    margin-bottom: 8px;
    color: #333;
}

input {
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    width: 100%;
    transition: border 0.3s ease-in-out;
}

input:focus {
    border-color: #00796b;
    outline: none;
}

button {
    padding: 12px;
    background-color: #00796b; /* Teal color */
    border: none;
    color: white;
    font-size: 16px;
    border-radius: 6px;
    cursor: pointer;
    width: 100%;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #004d40;
}

/* Footer Styles */
footer {
    background-color: #003366;
    padding: 15px 0;
    position: sticky;
    bottom: 0;
    width: 100%;
    color: white;
    text-align: center;
}

.footer-content {
    font-size: 14px;
}

/* Loader Styles */
.loader {
    display: none;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    border: 8px solid #f3f3f3;
    border-top: 8px solid #00796b;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 2s linear infinite;
}

@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}

/* Responsive Design */
@media (max-width: 768px) {
    .form-container {
        margin-top: 20px;
        padding: 20px;
    }

    h2 {
        font-size: 24px;
    }

    p {
        font-size: 14px;
    }
}

</style>