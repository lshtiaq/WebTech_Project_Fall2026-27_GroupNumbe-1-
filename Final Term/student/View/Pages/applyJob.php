<?php
require_once __DIR__ . "/../../Controller/applyJobController.php";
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

        <div class="container">
            <div class="job-summary">
                <div class="job-summary-top">
                    <div class="job-company-logo">
                        <img src="../Assets/company-icon.png" alt="Company Logo" />
                    </div>
                    <div class="job-summary-identity">
                        <h2><?php echo htmlspecialchars($AppliedPosition); ?></h2>
                        <p class="job-summary-company"><?php echo htmlspecialchars($CompanyName); ?></p>
                    </div>
                </div>

                <p class="job-summary-meta"><?php echo htmlspecialchars($JobMeta); ?></p>
                <p class="job-summary-location"><?php echo htmlspecialchars($WorkLocation); ?></p>

                <?php
                if($SalaryRange != "")
                    {
                ?>
                <p class="job-summary-salary"><?php echo htmlspecialchars($SalaryRange); ?></p>
                <?php
                    }
                ?>

                <?php
                if(count($JobSkills) > 0)
                    {
                ?>
                <div class="job-skills">
                    <?php
                    foreach($JobSkills as $Skill)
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

                <p class="job-summary-description"><?php echo htmlspecialchars($JobDescription); ?></p>
                <p class="job-summary-deadline">Application Deadline: <?php echo htmlspecialchars($Deadline); ?></p>
            </div>

            <form method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="job_id" value="<?php echo (int)$JobId; ?>">

                <fieldset>
                    <legend>Applicant Information</legend>

                    <table>
                        <tr>
                            <td><label for="ApplicantName">Full Name:</label></td>
                            <td>
                                <input type="text" id="ApplicantName" name="ApplicantName" value="<?php echo htmlspecialchars($ApplicantName); ?>" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td><label for="Email">Email:</label></td>
                            <td>
                                <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email); ?>" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td><label for="Phone">Phone:</label></td>
                            <td>
                                <input type="tel" id="Phone" name="Phone" value="<?php echo htmlspecialchars($Phone); ?>" readonly>
                            </td>
                        </tr>
                    </table>
                </fieldset>

                <fieldset>
                    <legend>Application Details</legend>

                    <table>
                        <tr>
                            <td><label for="CV">CV (PDF):</label></td>
                            <td>
                                <input type="file" id="CV" name="CV" accept=".pdf,application/pdf" required>
                                <span class="error" id="CVError"><?php echo $CvError; ?></span>
                            </td>
                        </tr>

                        <tr>
                            <td><label for="PortfolioURL">Portfolio URL:</label></td>
                            <td>
                                <input type="url" id="PortfolioURL" name="PortfolioURL" placeholder="https://yourportfolio.com" value="<?php echo htmlspecialchars($PortfolioURL); ?>">
                                <span class="error" id="PortfolioError"><?php echo $PortfolioError; ?></span>
                            </td>
                        </tr>

                        <tr>
                            <td><label for="CoverLetter">Cover Letter:</label></td>
                            <td>
                                <textarea id="CoverLetter" name="CoverLetter" maxlength="2000" placeholder="Tell the employer why you are a good fit"><?php echo htmlspecialchars($CoverLetter); ?></textarea>
                                <span class="error" id="CoverLetterError"><?php echo $CoverLetterError; ?></span>
                            </td>
                        </tr>
                    </table>
                </fieldset>

                <span class="error"><?php echo htmlspecialchars($Message); ?></span>

                <div class="buttons">
                    <input type="submit" id="submit" value="Submit Application">
                    <a href="jobs.php" class="cancel-button">Cancel</a>
                </div>
            </form>
        </div>
    </div>
  </body>
</html>
