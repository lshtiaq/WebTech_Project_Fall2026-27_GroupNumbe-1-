<?php
require_once __DIR__ . "/../../Controller/dashboardController.php";
?>
<!doctype html>
<html lang="en-us">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale = 1.0" />
    <title>AIUB PLACEMENT HUB</title>
    <link rel="stylesheet" href="../Design/style.css" />
    <script src="../JS/script.js" defer></script>
  </head>

  <body>
    <header class="header">
      <div class="logo-section">
        <div class="logo">
          <img src="../Assets/aiub-logo.png" alt="AIUB Logo" />
        </div>

        <div class="brand-name">
          <h1>AIUB</h1>
          <p>PLACEMENT HUB</p>
        </div>
      </div>
      <div class="user-section">
        <span id="userNameHeader">Welcome, <?php echo htmlspecialchars(strtoupper($FullName)); ?></span>
        <a href="logout.php">Logout</a>
      </div>
    </header>

    <div class="main-container">
        <aside class="sidebar">
            <nav>
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="profile.php">My Profile</a>
                <a href="editProfile.php">Edit Profile</a>
                <a href="alumni.php">Alumni List</a>
                <a href="jobs.php">Job Listings</a>
            </nav>
        </aside>

        <main class="dashboard">
          <section class="welcome-banner">
                <h2 id="dashboardName">Hello, <?php echo htmlspecialchars($FullName); ?>!</h2>
                <p>
                    Your next opportunity could be one alumni message away.
                </p>
            </section>

            <section class="stats-container">
                <div class="blue-card">
                    <h2><?php echo (int)$OpenJobsCount; ?></h2>
                    <p>Open jobs</p>
                </div>

                <div class="yellow-card">
                    <h2><?php echo (int)$AlumniCount; ?></h2>
                    <p>Alumni</p>
                </div>

                <div class="red-card">
                    <h2><?php echo (int)$ApplicationCount; ?></h2>
                    <p>CVs dropped</p>
                </div>
            </section>

            <section class="content-section">
                <div class="section-heading">
                    Latest Jobs
                </div>

                <div class="job-list">
                    <?php
                    if(count($LatestJobs) > 0)
                        {
                            foreach($LatestJobs as $Job)
                                {
                    ?>
                    <div class="job-item">
                        <div class="job-info">
                            <h3><?php echo htmlspecialchars($Job["Title"]); ?></h3>
                            <p><?php echo htmlspecialchars($Job["Meta"]); ?></p>
                        </div>
                        <a href="applyJob.php?job_id=<?php echo (int)$Job["Id"]; ?>" class="view-button">View</a>
                    </div>
                    <?php
                                }
                        }
                    else
                        {
                    ?>
                    <p class="empty-message">No available jobs right now.</p>
                    <?php
                        }
                    ?>
                </div>
            </section>
        </main>
    </div>
  </body>
</html>
