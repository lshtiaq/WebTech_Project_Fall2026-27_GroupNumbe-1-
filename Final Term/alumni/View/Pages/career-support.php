<?php
require_once __DIR__ . "/../../Controller/AuthHelper.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = !empty($_SESSION["loged_in"]) && !empty($_SESSION["alumni_id"]);
$activeTopNav = "career-support";
$activeSidebar = "";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Career Support</title>
    <link rel="stylesheet" href="../Design/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="icon" href="../Assets/aiub-favicon.png" type="image/png" />
  </head>
  <body>
    <?php require __DIR__ . "/../Includes/header.php"; ?>

    <?php if ($isLoggedIn): ?>
      <div class="dashboard-shell">
        <?php require __DIR__ . "/../Includes/sidebar.php"; ?>
        <main class="dashboard-main">
    <?php else: ?>
      <main class="dashboard-main container">
    <?php endif; ?>

      <div class="breadcrumbs">
        <a href="<?php echo $isLoggedIn ? "alumni-dashboard.php" : "alumni-login.php"; ?>"><?php echo $isLoggedIn ? "Dashboard" : "Login"; ?></a> / Career support
      </div>
      <div class="page-header">
        <h1>Career support</h1>
      </div>

      <section class="section-grid career-support-cards">
        <article class="section-card">
          <div class="section-header">
            <h2>Career guidance</h2>
          </div>
          <p>Explore open roles, review application requirements, and use your alumni network to learn about career paths.</p>
          <a class="btn btn-primary" href="find-jobs.php">Browse job openings</a>
        </article>
        <article class="section-card">
          <div class="section-header">
            <h2>Alumni connections</h2>
          </div>
          <p>Find graduates by department, graduation year, and industry to build professional connections.</p>
          <a class="btn btn-primary" href="alumni-directory.php">Open alumni directory</a>
        </article>
        <article class="section-card">
          <div class="section-header">
            <h2>Contact the Career Center</h2>
          </div>
          <p>For career portal assistance, contact the Career Center by email.</p>
          <a class="btn btn-primary" href="mailto:careers@aiub.edu">Email Career Center</a>
        </article>
      </section>

    <?php if ($isLoggedIn): ?>
        </main>
      </div>
    <?php else: ?>
      </main>
    <?php endif; ?>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
