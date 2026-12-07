<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login | AIUB Placement Hub</title>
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
            <span>New to AIUB Placement Hub?</span>
            <a href="register.php">Create Account</a>
        </div>
    </header>

    <main class="auth-main">
        <section class="auth-card">
            <div class="auth-card-heading">
                <h2>Student Login</h2>
                <p>Sign in to continue to your placement hub.</p>
            </div>

            <form id="loginForm" class="auth-form" novalidate>
                <div class="auth-field">
                    <label for="loginStudentID">Student ID</label>
                    <input type="text" id="loginStudentID" name="StudentID" placeholder="Enter your student ID" autocomplete="username" required>
                    <p class="validation-error" id="loginStudentIDError"></p>
                </div>

                <div class="auth-field">
                    <label for="loginPassword">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="loginPassword" name="Password" placeholder="Enter your password" autocomplete="current-password" required>
                        <button type="button" class="password-toggle" data-target="loginPassword" aria-label="Show password">Show</button>
                    </div>
                    <p class="validation-error" id="loginPasswordError"></p>
                </div>

                <div class="remember-row">
                    <label class="remember-option" for="rememberMe">
                        <input type="checkbox" id="rememberMe" name="RememberMe">
                        <span>Remember Me</span>
                    </label>
                </div>

                <button type="submit" class="auth-submit">Login</button>
                <p class="auth-message" id="loginMessage" aria-live="polite"></p>
            </form>

            <p class="auth-switch">Don't have an account? <a href="register.php">Register here</a></p>
        </section>
    </main>
</body>
</html>
