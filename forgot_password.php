<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penda Health Care - Forgot Password</title>
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>
    <main class="main-container">
        <div class="overlay"></div>
        <div class="form-container">
            <div class="form-box">
                <h2>Forgot Password</h2>
                <form action="send_email_reset_pswd.php" method="POST">
                    <input type="email" name="email" placeholder="Enter your email" required>
                    <button type="submit">Reset Password</button>
                    <p>Remember your password? <a href="index.php#login-form">Login</a></p>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
