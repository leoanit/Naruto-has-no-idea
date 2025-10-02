// Function to open the 'Add Patient' modal
function openForm() {
    document.getElementById("addPatientModal").style.display = "block";
}

// Function to close the 'Add Patient' modal
function closeAddForm() {
    document.getElementById("addPatientModal").style.display = "none";
}

// Close modal if clicked outside the modal content
window.onclick = function(event) {
    if (event.target == document.getElementById('editPatientModal')) {
        closeEditForm();
    }
}

// Function to open the edit modal and populate the fields with patient data
function openEditModal(patient_id, name, email, phone, national_id, dob) {
    document.getElementById('editPatientId').value = patient_id;
    document.getElementById('editPatientCode').value = patient_id;
    document.getElementById('editEditName').value = name;
    document.getElementById('editEditEmail').value = email;
    document.getElementById('editEditPhone').value = phone;
    document.getElementById('editEditNationalId').value = national_id;
    document.getElementById('editEditDob').value = dob;
    document.getElementById('editPatientModal').style.display = 'block';
}

// Function to close the modal
function closeEditForm() {
    document.getElementById('editPatientModal').style.display = 'none';
}

// Close the modal if the user clicks outside of it
window.onclick = function(event) {
    var modal = document.getElementById('editPatientModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
function deletePatient(patientId) {
    console.log("Deleting patient with ID: " + patientId);
    if (confirm("Are you sure you want to delete this patient?")) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "delete_patient.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.send("id=" + patientId);
        xhr.onload = function() {
            if (xhr.status == 200) {
                alert("Patient deleted successfully.");
                window.location.reload();
            } else {
                alert("Error deleting patient.");
            }
        };
    }
}
