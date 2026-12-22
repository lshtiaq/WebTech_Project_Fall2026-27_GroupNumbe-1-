<?php
require_once __DIR__ . "/../../Controller/jobsController.php";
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
                <a href="dashboard.php">Dashboard</a>
                <a href="profile.php">My Profile</a>
                <a href="editProfile.php">Edit Profile</a>
                <a href="alumni.php">Alumni List</a>
                <a href="jobs.php" class="active">Job Listings</a>
            </nav>
        </aside>

        <main class="dashboard">
            <?php
            if($SuccessMessage != "")
                {
            ?>
            <p class="success-message"><?php echo htmlspecialchars($SuccessMessage); ?></p>
            <?php
                }
            ?>

            <div class="jobs-grid">
                <?php
                if(count($JobList) > 0)
                    {
                        foreach($JobList as $Job)
                            {
                ?>
                <div class="job-card">
                    <div class="job-card-top">
                        <div class="job-company-logo">
                            <img src="../Assets/company-icon.png" alt="Company Logo" />
                        </div>
                        <div class="job-identity">
                            <h3><?php echo htmlspecialchars($Job["Title"]); ?></h3>
                            <p class="job-company"><?php echo htmlspecialchars($Job["Company"]); ?></p>
                        </div>
                    </div>

                    <p class="job-meta"><?php echo htmlspecialchars($Job["Meta"]); ?></p>

                    <p class="job-location"><?php echo htmlspecialchars($Job["Location"]); ?></p>

                    <?php
                    if($Job["Salary"] != "")
                        {
                    ?>
                    <p class="job-salary"><?php echo htmlspecialchars($Job["Salary"]); ?></p>
                    <?php
                        }
                    ?>

                    <?php
                    if(count($Job["Skills"]) > 0)
                        {
                    ?>
                    <div class="job-skills">
                        <?php
                        foreach($Job["Skills"] as $Skill)
                            {
                        ?>
                        <span class="job-skill"><?php echo htmlspecialchars($Skill); ?></span>
                        <?php
                            }
                        ?>
                    </div>
                    <?php
                        }
                    ?>

                    <p class="job-description"><?php echo htmlspecialchars($Job["Description"]); ?></p>

                    <p class="job-deadline">Deadline: <?php echo htmlspecialchars($Job["Deadline"]); ?></p>

                    <div class="job-actions">
                        <?php
                        if($Job["Applied"])
                            {
                        ?>
                        <span class="applied-badge">Applied</span>
                        <?php
                            }
                        else
                            {
                        ?>
                        <a class="apply-button" href="applyJob.php?job_id=<?php echo $Job["Id"]; ?>">Apply Now</a>
                        <?php
                            }
                        ?>
                    </div>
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
        </main>
    </div>
  </body>
</html>
