<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penda Health Care - Login & Sign Up</title>
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>
    <main class="main-container" style="background-image: url('images/logo.jpg');">
        <!-- Overlay with semi-opacity -->
        <div class="overlay"></div>

        <!-- Form Container -->
        <div class="form-container">
            <div class="form-box" id="login-form">
                <h2>Doctor Login</h2>
                <form action="login.php" method="POST">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit">Login</button>
                    <p>Don't have an account? <a href="index.php#signup-form" onclick="showSignupForm()">Sign up</a></p>
                    <p><a href="forgot_password.php">Forgot your password?</a></p> 
                </form>
            </div>

            <div class="form-box" id="signup-form" style="display: none;">
                <h2>Doctor Sign Up</h2>
                <form action="signup.php" method="POST">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <input type="password" name="confirm-password" placeholder="Confirm Password" required>
                    <button type="submit">Sign Up</button>
                    <p>Already have an account? <a href="#" onclick="showLoginForm()">Login</a></p>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2024 Penda Health Care. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        function showSignupForm() {
            document.getElementById('login-form').style.display = 'none';
            document.getElementById('signup-form').style.display = 'block';
        }

        function showLoginForm() {
            document.getElementById('login-form').style.display = 'block';
            document.getElementById('signup-form').style.display = 'none';
        }
    </script>
</body>
</html>
