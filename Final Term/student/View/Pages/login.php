<?php
include "../../Controller/loginController.php"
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
                    <input type="text" id="loginStudentID" name="StudentID" placeholder="Enter your student ID" value="<?php echo $UserName?>">
                     <span class="Error" style = "color :  red; font-size: 14px;">
                         <?php echo $UserNameError?>
                     </span>
                </div>

                <div class="auth-field">
                    <label for="loginPassword">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="loginPassword" name="Password" placeholder="Enter your password" value="<?php echo $Password ?>">
                    </div>
                    <span class="Error" style = "color :  red; font-size: 14px;">
                            <?php echo $PasswordError ?>
                    </span>
                </div>

                <div class="remember-row">
                    <label class="remember-option" for="rememberMe">
                        <input type="checkbox" id="rememberMe" name="RememberMe">
                        <span>Remember me</span>
                    </label>
                </div>

                <input type="submit" id="submit" class="auth-submit" value="Login">
            </form>

            <p class="auth-switch">Don't have an account? <a href="register.php">Register here</a></p>
        </section>
    </main>
</body>
</html>
