<?php
include('includes/auth.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.tiny.cloud/1/uhft9zbh2hay738m66lcrzmq0o9slfc4qklp0f1dngaxptba/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <title>Schedule Appointment</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/sent-notifications.css">
    <script>
        tinymce.init({
            selector: '#docEditor',
            height: 400,
            plugins: 'lists link image table',
            toolbar: 'undo redo | bold italic underline | numlist bullist | link image table',
            menubar: false
        });
    </script>
</head>
<body>

<?php include('includes/sidebarmenu.php'); ?>
    <div class="content">
        <!-- Header -->
        <?php include('includes/header.php'); ?>

        <!-- Appointment Form -->
        <div class="editor-container">
            <h2 class="page-title">Schedule Appointment</h2>

            <form method="POST" action="send_email.php" class="appointment-form">
                <div class="form-group">
                    <label for="email">Recipient Email:</label>
                    <input type="email" id="email" name="email" placeholder="Enter patient's email address" required>
                </div>

                <div class="form-group">
                    <label for="subject">Appointment Subject:</label>
                    <textarea id="subject" name="subject" placeholder="Enter the subject or notes for the appointment" rows="2" required></textarea>
                </div>

                <div class="form-group">
                    <label for="appointment_date">Appointment Date:</label>
                    <input type="datetime-local" name="appointment_date" required>
                </div>

                <div class="form-group">
                    <label for="docEditor">Detailed Notes:</label>
                    <textarea id="docEditor" name="content" placeholder="Write your detailed appointment notes here..."></textarea>
                </div>

                <div class="form-group submit-btn">
                    <button type="submit" class="btn">Schedule & Send Email</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<style>
    /* General Layout and Style */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f5f7fa;
    margin: 0;
    padding: 0;
    color: #333;
}

.content {
    padding: 30px;
    margin-top: 20px;
}

/* Header */
.page-title {
    font-size: 32px;
    font-weight: 600;
    color: #00796b;
    margin-bottom: 30px;
    text-align: center;
}

/* Appointment Form Container */
.editor-container {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    max-width: 800px;
    margin: 0 auto;
    border-top: 5px solid #00796b;
}

/* Form Elements */
.appointment-form .form-group {
    margin-bottom: 20px;
}

.appointment-form label {
    font-size: 16px;
    font-weight: 500;
    color: #333;
    margin-bottom: 5px;
    display: block;
}

.appointment-form input, 
.appointment-form textarea {
    width: 100%;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
    color: #555;
    background-color: #fafafa;
    transition: border-color 0.3s ease-in-out;
}

.appointment-form input:focus,
.appointment-form textarea:focus {
    border-color: #00796b;
    outline: none;
}

/* Submit Button */
.appointment-form .submit-btn {
    text-align: center;
}

.appointment-form .btn {
    background-color: #00796b;
    color: white;
    padding: 15px 30px;
    border: none;
    border-radius: 50px;
    font-size: 16px;
    cursor: pointer;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s, box-shadow 0.3s;
}

.appointment-form .btn:hover {
    background-color: #004d40;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

/* Responsive Design */
@media (max-width: 768px) {
    .editor-container {
        padding: 20px;
    }

    .page-title {
        font-size: 28px;
    }

    .appointment-form label {
        font-size: 14px;
    }

    .appointment-form input, 
    .appointment-form textarea {
        font-size: 14px;
    }

    .appointment-form .btn {
        font-size: 14px;
        padding: 12px 24px;
    }
}

</style>