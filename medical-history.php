<?php
// Include config file to connect to the database
include('includes/config.php');
include('includes/auth.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Penda Doctor's Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/medic-history.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include('includes/sidebarmenu.php'); ?>

    <!-- Main Content -->
    <div class="content">
        <?php include('includes/header.php'); ?>

        <!-- Patient Selection Section -->
        <div class="patient-selection-container">
            <h3 class="patient-selection-title">Select Patient</h3>
            <form action="" method="get" class="patient-selection-form">
                <div class="patient-dropdown-container">
                    <label for="patient_id" class="patient-dropdown-label">Choose a Patient:</label>
                    <select name="patient_id" id="patient_id" class="patient-dropdown" required>
                        <option value="">Select Patient</option>
                        <?php
                        // Fetch patient list from database
                        $query = "SELECT id, name FROM patients";
                        $result = $conn->query($query);
                        
                        // Loop through patients and display as options
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="view-history-btn">View History</button>
            </form>
        </div>

        

        <?php
        // Check if a patient is selected and fetch medical history
        if (isset($_GET['patient_id']) && !empty($_GET['patient_id'])) {
            $patient_id = $_GET['patient_id'];
            
            // Query to fetch medical history for the selected patient
            $query = "SELECT * FROM medical_history WHERE patient_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $patient_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                // Display medical history
                echo '<div class="patient-history-container">';
                echo '<h2>Medical History of Patient ID: ' . htmlspecialchars($patient_id) . '</h2>';
                echo '<table class="history-table">';
                echo '<thead><tr><th>Date</th><th>Diagnosis</th><th>Treatment</th><th>Doctor\'s Notes</th></tr></thead>';
                echo '<tbody>';

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['date']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['diagnosis']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['treatment']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['doctor_notes']) . "</td>";
                    echo "</tr>";
                }

                echo '</tbody></table>';
                
                // Display Set Medication Reminder button
                echo '<div class="reminder-btn-container">';
                echo '<button class="reminder-btn" id="setReminderBtn">Set Medication Reminder</button>';
                echo '</div>';
                
                echo '</div>';
            } else {
                echo '<p>No medical history available for this patient.</p>';
            }
        }
        ?>

        <!-- Modal for Setting Reminder -->
        <div id="reminderModal" class="modal" style="display:none; position: fixed; z-index: 1; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgb(0,0,0); background-color: rgba(0,0,0,0.4);">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2>Set Medication Reminder</h2>
                <form action="set-reminder.php" method="post" id="reminderForm">
                    <label for="medication">Medication Name:</label>
                    <input type="text" id="medication" name="medication" required><br><br>

                    <label for="reminderDate">Reminder Date:</label>
                    <input type="date" id="reminderDate" name="reminderDate" required><br><br>

                    <label for="reminderTime">Reminder Time:</label>
                    <input type="time" id="reminderTime" name="reminderTime" required><br><br>

                    <label for="frequency">Frequency:</label>
                    <select id="frequency" name="frequency" required>
                        <option value="">Select Frequency</option>
                        <option value="30_sec">30 seconds</option>
                        <option value="1_min">1 minute</option>
                        <option value="2_min">2 minutes</option>
                        <option value="4_min">4 minutes</option>
                    </select><br><br>

                    <label for="numberOfDays">Number of Days:</label>
                    <input type="number" id="numberOfDays" name="numberOfDays" min="1" required><br><br>

                    <!-- Hidden input field to store patient_id -->
                    <input type="hidden" name="patient_id" value="<?php echo htmlspecialchars($patient_id); ?>">

                    <button type="submit" class="reminder-btn">Set Reminder</button>
                </form>
            </div>
        </div>
        <!-- Loader and Overlay -->
        <div class="overlay" id="overlay"></div>
        <div class="loader" id="loader"></div>

        <!-- Javascript for handling reminder intervals -->
        <script>
        document.addEventListener("DOMContentLoaded", function() {
            const modal = document.getElementById('reminderModal');
            const closeBtn = document.querySelector('.close');
            
            // Show the modal when needed
            function showModal() {
                modal.style.display = "block";
            }
            
            // Close the modal when 'x' is clicked
            closeBtn.onclick = function() {
                modal.style.display = "none";
            }

            // Trigger a reminder based on frequency and number of days
            function startReminder(frequency, reminderDate, reminderTime, numberOfDays) {
                let reminderInterval;
                let reminderTimes = calculateReminderTimes(reminderDate, reminderTime, frequency, numberOfDays);

                // For each reminder time, trigger the reminder
                reminderTimes.forEach((reminderTime, index) => {
                    setTimeout(function() {
                        alert(`Reminder #${index + 1}: It's time to take your medication!`);
                        // Optionally, send a request to mark the reminder as complete
                    }, reminderTime);
                });
            }

            // Function to calculate the reminder times based on frequency and number of days
            function calculateReminderTimes(reminderDate, reminderTime, frequency, numberOfDays) {
                let reminderDateTime = new Date(`${reminderDate}T${reminderTime}`);
                let reminderTimes = [];
                
                // Frequency mapping to milliseconds
                let frequencyInterval;
                switch (frequency) {
                    case '30_sec':
                        frequencyInterval = 30 * 1000;  // 30 seconds
                        break;
                    case '1_min':
                        frequencyInterval = 60 * 1000;  // 1 minute
                        break;
                    case '2_min':
                        frequencyInterval = 2 * 60 * 1000;  // 2 minutes
                        break;
                    case '4_min':
                        frequencyInterval = 4 * 60 * 1000;  // 4 minutes
                        break;
                    default:
                        frequencyInterval = 60 * 1000;  // default to 1 minute
                }

                // Calculate the reminder times for the specified number of days
                for (let i = 0; i < numberOfDays; i++) {
                    let reminderTime = reminderDateTime.getTime();
                    reminderTimes.push(reminderTime);

                    // Add the frequency interval to the next reminder time
                    reminderDateTime = new Date(reminderDateTime.getTime() + frequencyInterval);
                    reminderDateTime.setDate(reminderDateTime.getDate() + 1); // Move to the next day
                }
                return reminderTimes;
            }

            // When the form is submitted
            const reminderForm = document.getElementById('reminderForm');
            reminderForm.onsubmit = function(event) {
                event.preventDefault();  // Prevent form submission

                const medication = document.getElementById('medication').value;
                const reminderDate = document.getElementById('reminderDate').value;
                const reminderTime = document.getElementById('reminderTime').value;
                const frequency = document.getElementById('frequency').value;
                const numberOfDays = document.getElementById('numberOfDays').value;  // Get the number of days

                // Submit the form via AJAX to store the reminder in the database
                const formData = new FormData(reminderForm);
                fetch('set-reminder.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    alert("Reminder set successfully!");
                    startReminder(frequency, reminderDate, reminderTime, numberOfDays);  
                    modal.style.display = "none"; 
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            };
        });
        
    </script>

    </div>

    <script>
        // Modal functionality
        var modal = document.getElementById("reminderModal");
        var btn = document.getElementById("setReminderBtn");
        var span = document.getElementsByClassName("close")[0];

        btn.onclick = function() {
            modal.style.display = "block";
        }

        span.onclick = function() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
        
        $(document).ready(function() {
            $(document).ajaxStart(function() {
                $("#overlay, #loader").show();
            }).ajaxStop(function() {
                $("#overlay, #loader").hide();
            });
        });
    </script>
</body>
</html>
<style>
    /* Loader Styles */
.loader {
    border: 5px solid #f3f3f3; /* Light grey */
    border-top: 5px solid #3498db; /* Blue */
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 2s linear infinite;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 1000;
    display: none; /* Hidden by default */
}

@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}

/* Overlay to prevent interaction while loading */
.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 999;
    display: none; /* Hidden by default */
}
</style>