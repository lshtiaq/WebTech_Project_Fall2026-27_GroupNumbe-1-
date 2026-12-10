<?php
require_once __DIR__ . "/../../Controller/loginController.php";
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
        <section class="auth-card">
            <div class="auth-card-heading">
                <h2>Login</h2>
            </div>

            <?php if (isset($_GET["registered"])): ?>
                <p class="auth-message"></p>
            <?php elseif (isset($_GET["logged_out"])): ?>
                <p class="auth-message"></p>
            <?php endif; ?>

            <?php if ($LoginError !== ""): ?>
                <p class="auth-message" style="color:red;"><?php echo htmlspecialchars($LoginError, ENT_QUOTES, "UTF-8"); ?>
                </p>
            <?php endif; ?>

            <form id="loginForm" class="auth-form" method="post" action="">
                <div class="auth-field">
                    <label for="loginStudentID">Student ID</label>
                    <input type="text" id="loginStudentID" name="StudentID" placeholder="Enter your student ID"
                        value="<?php echo htmlspecialchars($StudentID, ENT_QUOTES, "UTF-8"); ?>" required>
                    <span class="error"><?php echo htmlspecialchars($StudentIDError, ENT_QUOTES, "UTF-8"); ?></span>
                </div>

                <div class="auth-field">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="Password" placeholder="Enter your password"
                        required>
                    <span class="error"><?php echo htmlspecialchars($PasswordError, ENT_QUOTES, "UTF-8"); ?></span>
                </div>

                <div class="remember-row">
                    <label class="remember-option" for="rememberMe">
                        <input type="checkbox" id="rememberMe" name="RememberMe" <?php echo $Remember ? "checked" : ""; ?>>
                        <span>Remember me</span>
                    </label>
                </div>

                <input type="submit" class="auth-submit" value="Login">
            </form>
            <p class="auth-switch">Don't have an account? <a href="register.php">Register here</a></p>
        </section>
    </main>
</body>

</html>