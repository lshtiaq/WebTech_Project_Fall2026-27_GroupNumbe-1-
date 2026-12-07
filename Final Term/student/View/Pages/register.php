<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | AIUB Placement Hub</title>
    <link rel="stylesheet" href="../Design/style.css">
    <script src="../../JS/auth.js" defer></script>
</head>
<body class="auth-body">
    <header class="header auth-header">
        <div class="logo-section">
            <div class="logo">
                <img src="../../Assets/aiub-logo.png" alt="AIUB Logo">
            </div>
            <div class="brand-name">
                <h1>AIUB</h1>
                <p>PLACEMENT HUB</p>
            </div>
        </div>
        <div class="auth-header-link">
            <span>Already registered?</span>
            <a href="login.php">Login</a>
        </div>
    </header>

    <main class="auth-main">
        <section class="auth-card register-card">
            <div class="auth-card-heading">
                <h2>Create Student Account</h2>
                <p>Join the AIUB Placement Hub community.</p>
            </div>

            <form id="registerForm" class="auth-form" novalidate>
                <div class="auth-field">
                    <label for="registerFullName">Full Name</label>
                    <input type="text" id="registerFullName" name="FullName" placeholder="Enter your full name" autocomplete="name" required>
                    <p class="validation-error" id="registerNameError"></p>
                </div>

                <div class="auth-field">
                    <label for="registerStudentID">Student ID</label>
                    <input type="text" id="registerStudentID" name="StudentID" placeholder="e.g. 24-59556-3" required>
                    <p class="validation-error" id="registerStudentIDError"></p>
                </div>

                <div class="auth-field">
                    <label for="registerEmail">AIUB Student Email</label>
                    <input type="email" id="registerEmail" name="Email" placeholder="yourid@student.aiub.edu" autocomplete="email" required>
                    <p class="validation-error" id="registerEmailError"></p>
                </div>

                <div class="auth-field">
                    <label for="registerPhone">Phone Number</label>
                    <input type="tel" id="registerPhone" name="Phone" placeholder="01XXXXXXXXX" autocomplete="tel" required>
                    <p class="validation-error" id="registerPhoneError"></p>
                </div>

                <div class="auth-field">
                    <label for="registerPassword">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="registerPassword" name="Password" placeholder="Create a password" autocomplete="new-password" required>
                        <button type="button" class="password-toggle" data-target="registerPassword" aria-label="Show password">Show</button>
                    </div>
                    <p class="validation-error" id="registerPasswordError"></p>
                </div>

                <div class="auth-field">
                    <label for="confirmPassword">Confirm Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="confirmPassword" name="ConfirmPassword" placeholder="Re-enter your password" autocomplete="new-password" required>
                        <button type="button" class="password-toggle" data-target="confirmPassword" aria-label="Show password">Show</button>
                    </div>
                    <p class="validation-error" id="confirmPasswordError"></p>
                </div>

                <button type="submit" class="auth-submit">Create Account</button>
                <p class="auth-message" id="registerMessage" aria-live="polite"></p>
            </form>

            <p class="auth-switch">Already have an account? <a href="login.php">Login here</a></p>
        </section>
    </main>
</body>
</html>
