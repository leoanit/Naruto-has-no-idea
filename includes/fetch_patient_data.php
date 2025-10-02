<?php
// Connect to the database
include('includes/config.php');

// Fetch patient data
$query = "SELECT id, patient_id, name, email, phone, national_id, dob FROM patients";
$result = $conn->query($query); 

if ($result && $result->num_rows > 0) {
    // Output patient data in table rows
    while ($row = $result->fetch_assoc()) { // Fetching each row as an associative array
        echo "
        <tr>
            <td>{$row['patient_id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['national_id']}</td>
            <td>{$row['dob']}</td>
            <td>
                <button class='edit-btn' onclick=\"openEditModal('{$row['patient_id']}', '{$row['name']}', '{$row['email']}', '{$row['phone']}', '{$row['national_id']}', '{$row['dob']}')\">
                    <i class='fas fa-edit'></i> Edit
                </button>
                <button class='delete-btn' onclick=\"deletePatient('{$row['id']}')\">
                    <i class='fas fa-trash-alt'></i> Delete
                </button>
            </td>
        </tr>";
    }
} else {
    // Display a message if no patients are found
    echo "<tr><td colspan='7' style='text-align: center;'>No patients found</td></tr>";
}

// Close the database connection
$conn->close(); 
?>
