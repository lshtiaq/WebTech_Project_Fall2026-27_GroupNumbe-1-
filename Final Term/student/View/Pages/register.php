<?php 
require_once __DIR__ . "/../../Controller/registrationController.php";
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AIUB Placement Hub</title>
    <link rel="stylesheet" href="../Design/style.css">
</head>

<body class="auth-body">

    <main class="auth-main">
        <section class="auth-card register-card">
            <div class="auth-card-heading">
                <h2>Create Account</h2>
            </div>

            <form id="registerForm" class="auth-form" method="post" action="">
                <div class="auth-field">
                    <label for="registerFullName">Name</label>
                    <input type="text" id="registerFullName" name="Name" placeholder="Enter your full name" value="<?php echo htmlspecialchars($Name); ?>">
                    <span class="error" style="color :  red; font-size: 14px;">
                        <?php echo $NameError; ?>
                    </span>
                </div>

                <div class="auth-field">
                    <label for="registerStudentID">ID</label>
                    <input type="text" id="registerStudentID" name="ID" placeholder="XX-XXXXX-X" value="<?php echo htmlspecialchars($ID); ?>">
                    <span class="error" style="color :  red; font-size: 14px;">
                        <?php echo $IDError; ?>
                    </span>
                </div>

                <div class="auth-field">
                    <label for="registerEmail">Student Email</label>
                    <input type="email" id="registerEmail" name="Email" placeholder="yourid@student.aiub.edu" value="<?php echo htmlspecialchars($Email); ?>">
                    <span class="error" style="color :  red; font-size: 14px;">
                        <?php echo $EmailError; ?>
                    </span>
                </div>

                <div class="auth-field">
                    <label for="registerPhone">Phone Number</label>
                    <input type="tel" id="registerPhone" name="Phone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($Phone); ?>">
                    <span class="error" style="color :  red; font-size: 14px;">
                        <?php echo $PhoneError; ?>
                    </span>
                </div>

                <div class="auth-field">
                    <label for="registerPassword">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="registerPassword" name="Password" placeholder="Create a password">
                    </div>
                    <span class="error" style="color :  red; font-size: 14px;">
                        <?php echo $PasswordError; ?>
                    </span>
                </div>

                <div class="auth-field">
                    <label for="confirmPassword">Confirm Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="confirmPassword" name="ConfirmPassword" placeholder="Re-enter your password">
                    </div>
                    <span class="error" style="color :  red; font-size: 14px;">
                        <?php echo $ConfirmPasswordError; ?>
                    </span>
                </div>

                <input type="submit" id="submit" class="auth-submit" value="Create Account">
            </form>

            <p class="auth-switch">Already have an account? <a href="login.php">Login</a></p>
        </section>
    </main>
</body>

</html>