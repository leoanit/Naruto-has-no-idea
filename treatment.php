<?php
include('includes/config.php');
include('includes/auth.php');

// Check if the form is submitted for adding treatment
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ensure the required fields are set
    if (isset($_POST['patient_id'], $_POST['diagnosis'], $_POST['treatment'], $_POST['date'])) {
        // Get form data
        $patient_id = $_POST['patient_id'];
        $diagnosis = $_POST['diagnosis'];
        $treatment = $_POST['treatment'];
        $doctor_notes = $_POST['doctor_notes'] ?? ''; // Optional field
        $date = $_POST['date'];

        // SQL query to insert treatment into medical_history table
        $query = "INSERT INTO medical_history (patient_id, diagnosis, treatment, doctor_notes, date) 
                  VALUES (?, ?, ?, ?, ?)";

        // Prepare and bind the query
        $stmt = $conn->prepare($query);
        $stmt->bind_param("issss", $patient_id, $diagnosis, $treatment, $doctor_notes, $date);

        // Execute query
        if ($stmt->execute()) {
            $message = "Treatment successfully added!";
        } else {
            $message = "Error: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        $message = "All required fields must be filled.";
    }
}

// Handle the patient search by patient_id
$patient_search_results = [];
if (isset($_POST['search_patient_id']) && !empty($_POST['search_patient_id'])) {
    $search_patient_id = $_POST['search_patient_id'];
    
    // Query to fetch patient details based on patient_id
    $query = "SELECT id, name, patient_id FROM patients WHERE patient_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $search_patient_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // If any patient found
    if ($result->num_rows > 0) {
        $patient_search_results = $result->fetch_assoc();
    } else {
        $message = "No patient found with Patient ID: " . htmlspecialchars($search_patient_id);
    }
    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Add Treatment</title>
    <link rel="stylesheet" href="css/treatment.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
<!-- Sidebar -->
<?php include('includes/sidebarmenu.php'); ?>

<!-- Main Content -->
<div class="content">
    <?php include('includes/header.php'); ?>
<!-- Add Treatment Page -->
<div class="add-treatment-container">
    <h3 class="add-treatment-title">Add Treatment</h3>

    <!-- Success/Error message -->
    <?php if (isset($message)) { echo "<p class='message'>$message</p>"; } ?>
    

    <!-- Patient Search Form -->
    <form action="treatment.php" method="POST" class="patient-search-form">
        <div class="input-container">
            <label for="search_patient_id" class="input-label">Search Patient by Patient ID:</label>
            <input type="text" id="search_patient_id" name="search_patient_id" class="input-field" placeholder="Enter Patient ID" required>
        </div>
        <button type="submit" class="search-btn">Search</button>
    </form>

    <?php if (!empty($patient_search_results)) { ?>
    <div class="patient-info">
        <h4>Patient Information</h4>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($patient_search_results['name']); ?></p>
        <p><strong>Patient ID:</strong> <?php echo htmlspecialchars($patient_search_results['patient_id']); ?></p>
    </div>
    <?php } ?>

    <!-- Form for adding a treatment -->
    <form action="treatment.php" method="POST" class="add-treatment-form">

        <!-- Patient ID (hidden) -->
        <?php if (!empty($patient_search_results)) { ?>
            <input type="hidden" name="patient_id" value="<?php echo htmlspecialchars($patient_search_results['id']); ?>">
        <?php } ?>

        <!-- Diagnosis Input -->
        <div class="input-container">
            <label for="diagnosis" class="input-label">Diagnosis:</label>
            <input type="text" id="diagnosis" name="diagnosis" required class="input-field" placeholder="Enter Diagnosis">
        </div>

        <!-- Treatment Input -->
        <div class="input-container">
            <label for="treatment" class="input-label">Treatment:</label>
            <input type="text" id="treatment" name="treatment" required class="input-field" placeholder="Enter Treatment">
        </div>

        <!-- Doctor Notes Input -->
        <div class="input-container">
            <label for="doctor_notes" class="input-label">Doctor's Notes:</label>
            <textarea id="doctor_notes" name="doctor_notes" class="input-field" placeholder="Enter Doctor's Notes"></textarea>
        </div>

        <!-- Date of Treatment (hidden) -->
        <input type="hidden" id="date" name="date" value="<?php echo date('Y-m-d'); ?>">

        <!-- Submit Button -->
        <button type="submit" class="submit-btn">Add Treatment</button>
    </form>
</div>

</body>
</html>
