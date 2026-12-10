<?php
require_once __DIR__ . "/../../Controller/registrationController.php";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AIUB Placement Hub - Register</title>
    <link rel="stylesheet" href="../Design/style.css">
</head>
<body class="auth-body">
    <main class="auth-main">
        <section class="auth-card register-card">
            <div class="auth-card-heading"><h2>Create Account</h2></div>

            <?php if ($RegistrationError !== ""): ?>
                <p class="auth-message" style="color:red;"><?php echo htmlspecialchars($RegistrationError, ENT_QUOTES, "UTF-8"); ?></p>
            <?php endif; ?>

            <form id="registerForm" class="auth-form" method="post" action="" novalidate>
                <div class="auth-field">
                    <label for="registerFullName">Full Name</label>
                    <input type="text" id="registerFullName" name="FullName" value="<?php echo htmlspecialchars($Name, ENT_QUOTES, "UTF-8"); ?>" required>
                    <span class="error"><?php echo htmlspecialchars($Errors["FullName"], ENT_QUOTES, "UTF-8"); ?></span>
                </div>

                <div class="auth-field">
                    <label for="registerStudentID">Student ID</label>
                    <input type="text" id="registerStudentID" name="StudentID" placeholder="24-59556-3" value="<?php echo htmlspecialchars($ID, ENT_QUOTES, "UTF-8"); ?>" required>
                    <span class="error"><?php echo htmlspecialchars($Errors["StudentID"], ENT_QUOTES, "UTF-8"); ?></span>
                </div>

                <div class="auth-field">
                    <label for="registerEmail">AIUB Student Email</label>
                    <input type="email" id="registerEmail" name="Email" placeholder="24-59556-3@student.aiub.edu" value="<?php echo htmlspecialchars($Email, ENT_QUOTES, "UTF-8"); ?>" required>
                    <span class="error"><?php echo htmlspecialchars($Errors["Email"], ENT_QUOTES, "UTF-8"); ?></span>
                </div>

                <div class="auth-field">
                    <label for="registerPhone">Phone Number</label>
                    <input type="tel" id="registerPhone" name="Phone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($Phone, ENT_QUOTES, "UTF-8"); ?>" required>
                    <span class="error"><?php echo htmlspecialchars($Errors["Phone"], ENT_QUOTES, "UTF-8"); ?></span>
                </div>

                <div class="auth-field">
                    <label for="registerPassword">Password</label>
                    <input type="password" id="registerPassword" name="Password" required>
                    <span class="error"><?php echo htmlspecialchars($Errors["Password"], ENT_QUOTES, "UTF-8"); ?></span>
                </div>

                <div class="auth-field">
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="ConfirmPassword" required>
                    <span class="error"><?php echo htmlspecialchars($Errors["ConfirmPassword"], ENT_QUOTES, "UTF-8"); ?></span>
                </div>

                <input type="submit" class="auth-submit" value="Create Account">
            </form>
            <p class="auth-switch">Already have an account? <a href="login.php">Login here</a></p>
        </section>
    </main>
</body>
</html>
