<?php
include "../../Controller/registrationController.php"
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AIUB Placement Hub</title>
    <link rel="stylesheet" href="../Design/style.css">
    <script src="../../JS/auth.js" defer></script>
</head>
<body class="auth-body">

    <main class="auth-main">
        <section class="auth-card register-card">
            <div class="auth-card-heading">
                <h2>Create Account</h2>
            </div>

            <form id="registerForm" class="auth-form" novalidate>
                <div class="auth-field">
                    <label for="registerFullName">Full Name</label>
                    <input type="text" id="registerFullName" name="FullName" placeholder="Enter your full name" required>
                </div>

                <div class="auth-field">
                    <label for="registerStudentID">Student ID</label>
                    <input type="text" id="registerStudentID" name="StudentID" placeholder="XX-XXXXX-X" required>
                </div>

                <div class="auth-field">
                    <label for="registerEmail">AIUB Student Email</label>
                    <input type="email" id="registerEmail" name="Email" placeholder="yourid@student.aiub.edu" required>
                </div>

                <div class="auth-field">
                    <label for="registerPhone">Phone Number</label>
                    <input type="tel" id="registerPhone" name="Phone" placeholder="01XXXXXXXXX" required>
                </div>

                <div class="auth-field">
                    <label for="registerPassword">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="registerPassword" name="Password" placeholder="Create a password" required>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="confirmPassword">Confirm Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="confirmPassword" name="ConfirmPassword" placeholder="Re-enter your password" required>
                    </div>
                </div>

                <input type="submit" id="submit" class="auth-submit" value="Create Account">
            </form>

            <p class="auth-switch">Already have an account? <a href="login.php">Login here</a></p>
        </section>
    </main>
</body>
</html>
