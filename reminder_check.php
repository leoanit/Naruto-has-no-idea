<?php
require 'includes/config.php';
require 'includes/auth.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Medication Reminder Service</title>
    <link rel="stylesheet" href="css/dashboard.css"> 
    <script>
        function checkReminders() {
            setInterval(function() {
                var xhr = new XMLHttpRequest();
                xhr.open('GET', 'check_reminders.php', true);
                xhr.onload = function() {
                    if (xhr.status === 200) {
                        console.log(xhr.responseText);
                        displayReminders();
                    } else {
                        console.error('Error: ' + xhr.status);
                    }
                };
                xhr.send();
            }, 30000);
        }

        function displayReminders() {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'fetch_reminders.php', true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    document.getElementById('reminders').innerHTML = xhr.responseText;
                } else {
                    console.error('Error fetching reminders');
                }
            };
            xhr.send();
        }

        window.onload = function() {
            checkReminders();
            displayReminders();
        };
    </script>
</head>
<body>
    <?php include('includes/sidebarmenu.php'); ?>

    <div class="content">
        <?php include('includes/header.php'); ?>

        <div class="reminders-section">
            <h2>Upcoming Medication Reminders</h2>
            <div id="reminders" class="reminders-container">
            <!-- Reminders will be dynamically loaded here -->
            </div>
        </div>

        <style>
            .reminders-section {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            }

            .reminders-section h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 15px;
            }

            .reminders-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
            }

            .reminder-item {
            background-color: #fff;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            }

            .reminder-item .reminder-time {
            font-size: 18px;
            color: #666;
            }

            .reminder-item .reminder-description {
            font-size: 16px;
            color: #333;
            }
        </style></style>

    </div>
</body>
</html>
