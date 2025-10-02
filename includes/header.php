<div class="header">
    <div class="header-left">
        <h1>Welcome to Penda Doctor's Dashboard</h1>
        <p>Manage patient's data and schedule prenatal appointments effortlessly.</p>
    </div>
    <div class="header-right">
    <p class="greeting">Hello, <span class="doctor-username"><?php echo htmlspecialchars($doctorUsername); ?></span></p>
    <a href="logout.php" class="logout-btn" onclick="return confirmLogout()">Logout</a>
</div>

<script>
    function confirmLogout() {
        var confirmation = confirm("Are you sure you want to log out?");
        return confirmation;
    }
</script>

</div>

<style>
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #ffffff;
    color: #333;
    padding: 20px 30px;
    border-bottom: 2px solid #ddd;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
}

.header-left h1 {
    font-size: 28px;
    margin: 0;
    color: #2c3e50;
}

.header-left p {
    font-size: 16px;
    color: #7f8c8d;
    margin-top: 5px;
}

.header-right {
    display: flex;
    align-items: center;
    font-size: 16px;
}

.greeting {
    color: #3498db;
    font-weight: bold;
    margin-right: 20px;
}

.doctor-username {
    font-weight: bold;
    color: #2980b9;
}

.logout-btn {
    padding: 10px 20px;
    background-color: #3498db;
    color: white;
    text-decoration: none;
    border-radius: 30px;
    font-size: 14px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.logout-btn:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
}
</style>
