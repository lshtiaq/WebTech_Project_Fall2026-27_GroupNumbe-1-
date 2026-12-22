<?php
require_once __DIR__ . "/../../Controller/LoginController.php";
$activeTopNav = "";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Alumni Login</title>
    <link rel="stylesheet" href="../Design/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="icon" href="../Assets/aiub-favicon.png" type="image/png" />
    <script src="../JS/script.js" defer></script>
  </head>
  <body class="auth-page">
    <?php require __DIR__ . "/../Includes/header.php"; ?>

    <main class="auth-main">
      <div class="auth-panel auth-panel--login">
        <div class="auth-intro">
          <h1>Welcome, alumni login</h1>
          <p>Sign in to manage your profile, job activity, and student connections.</p>
        </div>

        <?php if ($Message !== ""): ?>
          <div class="alert-box<?php echo $MessageType === "error" ? " alert-box--error" : ""; ?>" role="alert">
            <?php echo htmlspecialchars($Message, ENT_QUOTES, "UTF-8"); ?>
          </div>
        <?php endif; ?>

        <form class="auth-form" id="loginForm" action="" method="post" onsubmit="return login_data()" novalidate>
          <div class="form-group">
            <label for="email">Email address</label>
            <input class="form-control" id="email" name="email" type="email" placeholder="name@aiub.edu" value="<?php echo htmlspecialchars($Email, ENT_QUOTES, "UTF-8"); ?>" required />
            <span class="error" id="EmailError" role="alert"><?php echo htmlspecialchars($EmailError, ENT_QUOTES, "UTF-8"); ?></span>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input class="form-control" id="password" name="password" type="password" placeholder="Enter your password" required />
            <span class="error" id="PasswordError" role="alert"><?php echo htmlspecialchars($PasswordError, ENT_QUOTES, "UTF-8"); ?></span>
          </div>

          <div class="link-row">
            <label class="inline-checkbox" for="remember-me">
              <input type="checkbox" id="remember-me" name="remember_me" <?php if ($Remember) echo "checked"; ?> />
              <span>Remember me</span>
            </label>
            <a class="small-link" href="career-support.php">Forgot password?</a>
          </div>

          <button class="btn btn-primary" type="submit">Login</button>
        </form>

        <div class="link-row link-row--space-22">
          <span>New to the portal?</span>
          <a class="small-link" href="alumni-register.php">Create alumni account</a>
        </div>

        <div class="link-row link-row--space-22">
          <span>Are you a student?</span>
          <a class="small-link" href="../../../student/View/Pages/login.php">Student Login</a>
        </div>

        <div class="link-row link-row--space-22">
          <a class="small-link" href="../../../index.html">← Back to role selection</a>
        </div>
      </div>
    </main>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
