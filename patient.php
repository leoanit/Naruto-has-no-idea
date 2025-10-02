<?php
include('includes/auth.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Penda Doctor's Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/patient.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include('includes/sidebarmenu.php'); ?>

    <!-- Main Content -->
    <div class="content">
        <?php include('includes/header.php'); ?>

        <div class="patient-container">
            <div class="patient-tbl">
                <h2>Patient Data</h2>
                <div class="add-patient">
                    <!-- Button to open the modal -->
                    <button onclick="openForm()">Add Patient</button>
                </div>
                <div class="patient-tbl-data">
                    <table>
                        <thead>
                            <tr>
                                <th>Patient ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone No</th>
                                <th>National ID</th>
                                <th>Date of Birth</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php include('includes/fetch_patient_data.php'); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Add Patient Modal Form -->
    <div class="modal" id="addPatientModal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeAddForm()">&times;</span>
            <h2>Add Patient</h2>
            <form action="add_patient.php" method="POST">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" placeholder="Enter full name" required>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter email address" required>
                <label for="phone">Phone Number:</label>
                <input type="text" id="phone" name="phone" placeholder="Enter phone number" required>
                <label for="national_id">National ID:</label>
                <input type="text" id="national_id" name="national_id" placeholder="Enter national ID" required>
                <label for="dob">Date of Birth:</label>
                <input type="date" id="dob" name="dob" required>
                <button type="submit">Submit</button>
            </form>
        </div>
    </div>

    <div class="modal" id="editPatientModal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeEditForm()">&times;</span>
            <h2>Edit Patient</h2>
            <form id="editPatientForm" method="POST" action="edit_patient.php">
                <input type="hidden" id="editPatientId" name="id">
                <input type="hidden" id="editPatientCode" name="patient_id">

                <label for="editName">Name:</label>
                <input type="text" id="editEditName" name="name" required>

                <label for="editEmail">Email:</label>
                <input type="email" id="editEditEmail" name="email" required>

                <label for="editPhone">Phone Number:</label>
                <input type="text" id="editEditPhone" name="phone" required>

                <label for="editNationalId">National ID:</label>
                <input type="text" id="editEditNationalId" name="national_id" required>

                <label for="editDob">Date of Birth:</label>
                <input type="date" id="editEditDob" name="dob" required>

                <button type="submit">Update Patient</button>
            </form>
        </div>
    </div>
    
    <script src="js/patient.js"></script>
</body>
</html>
