<div class="sidebar">
    <h2>Penda Hospital Doctor's Panel</h2>
    <ul>
        <li><a href="dashboard.php" class="<?= ($currentPage == 'dashboard') ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="patient.php" class="<?= ($currentPage == 'patient') ? 'active' : '' ?>"><i class="fas fa-users"></i> View Patients</a></li>
        <li><a href="schedule-appointments.php" class="<?= ($currentPage == 'schedule-appointments') ? 'active' : '' ?>"><i class="fas fa-bell"></i> Schedule Appointments</a></li>
        <li><a href="appointments.php" class="<?= ($currentPage == 'appointments') ? 'active' : '' ?>"><i class="fas fa-calendar-check"></i> Appointments</a></li>
        <!--<li><a href="profile.php" class="<?= ($currentPage == 'profile') ? 'active' : '' ?>"><i class="fas fa-user-md"></i> Profile</a></li>=-->
        <li><a href="treatment.php" class="<?= ($currentPage == 'treatment') ? 'active' : '' ?>"><i class="fas fa-stethoscope"></i> Treatment</a></li>
        <li><a href="reminder_check.php" class="<?= ($currentPage == 'reminders') ? 'active' : '' ?>"><i class="fas fa-bell"></i> Reminders</a></li>
        <li><a href="medical-history.php" class="<?= ($currentPage == 'medical-history') ? 'active' : '' ?>"><i class="fas fa-notes-medical"></i> Medical History</a></li>
        <!--<li class="dropdown">
            <a href="javascript:void(0)" class="dropdown-btn"><i class="fas fa-cogs"></i> More Options <i class="fas fa-chevron-down"></i></a>
            <div class="dropdown-content">
                <a href="manage-doctors.php">Manage Doctors</a>
                <a href="manage-nurses.php">Manage Nurses</a>
                <a href="manage-departments.php">Manage Departments</a>
            </div>
        </li>-->
        <!-- Logout with confirmation -->
        <li><a href="logout.php" onclick="return confirmLogout();"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<script>
    function confirmLogout() {
        return confirm("Are you sure you want to log out?");
    }
    var currentPage = window.location.pathname.split('/').pop().split('.')[0];
    document.querySelectorAll('.sidebar a').forEach(function(link) {
        if (link.href.includes(currentPage)) {
            link.classList.add('active');
        }
    });
    // Dropdown functionality
    document.querySelector('.dropdown-btn').addEventListener('click', function() {
        var dropdownContent = document.querySelector('.dropdown-content');
        dropdownContent.style.display = (dropdownContent.style.display === 'block') ? 'none' : 'block';
    });
</script>

<style>
    .sidebar ul {
        list-style-type: none;
        padding-left: 0;
    }

    .sidebar ul li {
        margin: 10px 0;
    }

    .sidebar ul li a {
        color: white;
        text-decoration: none;
        display: block;
        padding: 10px;
        border-radius: 4px;
        transition: background-color 0.3s;
    }

    .sidebar ul li a:hover, .sidebar ul li a.active {
        background-color: #3498db;
    }

    .sidebar ul li .dropdown-btn {
        cursor: pointer;
        padding: 10px;
        border-radius: 4px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }

    .sidebar ul li .dropdown-content {
        display: none;
        padding-left: 20px;
    }

    .sidebar ul li .dropdown-content a {
        padding: 8px 10px;
        background-color: #34495e;
        margin: 5px 0;
        border-radius: 4px;
    }

    .sidebar ul li .dropdown-content a:hover {
        background-color: #2980b9;
    }
</style>
