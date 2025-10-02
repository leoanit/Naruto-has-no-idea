<?php
include('includes/config.php');

// Query to fetch future reminders from the database
$query = "SELECT r.id, r.medication, r.reminder_date, r.reminder_time, r.frequency, r.number_of_days, r.emails_sent, r.last_email_sent, p.name, p.email 
          FROM reminders r
          JOIN patients p ON r.patient_id = p.id
          WHERE (r.reminder_date > CURDATE() OR (r.reminder_date = CURDATE() AND r.reminder_time > CURTIME()))";

$result = $conn->query($query);

if ($result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>
            <tr style='background-color: #f2f2f2;'>
                <th style='padding: 8px; text-align: left;'>Patient Name</th>
                <th style='padding: 8px; text-align: left;'>Medication</th>
                <th style='padding: 8px; text-align: left;'>Reminder Date</th>
                <th style='padding: 8px; text-align: left;'>Reminder Time</th>
                <th style='padding: 8px; text-align: left;'>Frequency</th>
                <th style='padding: 8px; text-align: left;'>Next Reminders</th>
            </tr>";

    // Loop through the results and display them
    while ($row = $result->fetch_assoc()) {
        $patientName = htmlspecialchars($row['name']);
        $medication = htmlspecialchars($row['medication']);
        $reminderDate = htmlspecialchars($row['reminder_date']);
        $reminderTime = htmlspecialchars($row['reminder_time']);
        $frequency = htmlspecialchars($row['frequency']);
        $numberOfDays = (int) htmlspecialchars($row['number_of_days']);
        $emailsSent = (int) htmlspecialchars($row['emails_sent']);
        $lastEmailSent = $row['last_email_sent'];

        // Generate reminders for the number of days specified
        $nextReminders = getMultipleReminders($reminderDate, $reminderTime, $frequency, $numberOfDays);

        echo "<tr>
                <td style='padding: 8px;'>$patientName</td>
                <td style='padding: 8px;'>$medication</td>
                <td style='padding: 8px;'>$reminderDate</td>
                <td style='padding: 8px;'>$reminderTime</td>
                <td style='padding: 8px;'>$frequency</td>
                <td style='padding: 8px;'>" . implode("<br>", $nextReminders) . "</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p style='font-family: Arial, sans-serif;'>No future reminders available at the moment.</p>";
}

$conn->close();

/**
 * Function to calculate multiple reminder times based on frequency and number of days
 */
function getMultipleReminders($reminderDate, $reminderTime, $frequency, $numberOfDays) {
    $reminderDateTime = new DateTime($reminderDate . ' ' . $reminderTime);
    $reminders = [];
    
    // Generate reminders for the specified number of days
    for ($day = 0; $day < $numberOfDays; $day++) {
        // Calculate reminder times for the day
        $remindersForDay = [];
        
        // Generate 3 reminders for the day
        for ($i = 0; $i < 3; $i++) {
            // Format the reminder time and add to the array
            $remindersForDay[] = $reminderDateTime->format('Y-m-d H:i:s');
            
            // Modify the reminder time based on the selected frequency
            switch ($frequency) {
                case '30_sec':
                    // Add 30 seconds between reminders
                    $reminderDateTime->modify('+30 seconds');
                    break;
                case '1_min':
                    // Add 1 minute between reminders
                    $reminderDateTime->modify('+1 minute');
                    break;
                case '2_min':
                    // Add 2 minutes between reminders
                    $reminderDateTime->modify('+2 minutes');
                    break;
                case '4_min':
                    // Add 4 minutes between reminders
                    $reminderDateTime->modify('+4 minutes');
                    break;
            }
        }

        // Add the reminders for the current day to the main reminders list
        $reminders[] = implode("<br>", $remindersForDay);

        // Move to the next day
        $reminderDateTime->modify('+1 day');
    }
    
    return $reminders;
}
?>
