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

            <form id="loginForm" class="auth-form" method="post" action="">
                <div class="auth-field">
                    <label for="loginStudentID">Student ID</label>
                    <input type="text" id="loginStudentID" name="ID" placeholder="Enter your student ID" value="<?php echo htmlspecialchars($ID) ?>">

                     <span class="error">
                         <?php echo $IDError?>
                     </span>
                </div>

                <div class="auth-field">
                    <label for="loginPassword">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="loginPassword" name="Password" placeholder="Enter your password">
                    </div>

                    <span class="error">
                            <?php echo $PasswordError ?>
                            <?php echo $Message ?>
                    </span>
                </div>

                <div class="remember-row">
                    <label class="remember-option" for="rememberMe">
                        <input type="checkbox" id="remember" name="Remember" <?php if($Remember) echo "Checked" ?> > Remember me
                    </label>
                </div>

                <input type="submit" id="submit" class="auth-submit" value="Login">
            </form>

            <p class="auth-switch">Don't have an account? <a href="register.php">Register</a></p>
            <p class="auth-switch">Are you an alumnus? <a href="../../../alumni/View/Pages/alumni-login.php">Alumni Login</a></p>
            <p class="auth-switch"><a href="../../../index.html">← Back to role selection</a></p>
        </section>
    </main>
</body>
</html>
