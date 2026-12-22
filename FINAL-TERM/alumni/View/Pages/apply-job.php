<?php
require_once __DIR__ . "/../../Controller/ApplicationController.php";
$activeTopNav = "jobs";
$activeSidebar = "find-jobs";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Apply for Job</title>
    <link rel="stylesheet" href="../Design/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="icon" href="../Assets/aiub-favicon.png" type="image/png" />
  </head>
  <body>
    <?php require __DIR__ . "/../Includes/header.php"; ?>

    <div class="dashboard-shell">
      <?php require __DIR__ . "/../Includes/sidebar.php"; ?>

      <main class="dashboard-main">
        <div class="breadcrumbs">
          <a href="alumni-dashboard.php">Dashboard</a> / <a href="find-jobs.php">Jobs</a> / Apply
        </div>

        <div class="page-header">
          <h1>Apply for <?php echo htmlspecialchars($AppliedPosition !== "" ? $AppliedPosition : "Job", ENT_QUOTES, "UTF-8"); ?></h1>
        </div>

        <?php if ($ApplicationMessage !== ""): ?>
          <div class="alert-box alert-box--error" role="alert">
            <?php echo htmlspecialchars($ApplicationMessage, ENT_QUOTES, "UTF-8"); ?>
          </div>
        <?php endif; ?>

        <section class="panel">
          <form class="form-layout" action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="apply_job_submit" value="1" />
            <input type="hidden" name="job_id" value="<?php echo $jobId; ?>" />

            <div class="form-grid">
              <div class="form-group">
                <label for="applicant_name">Applicant name</label>
                <input class="form-control" id="applicant_name" name="applicant_name" type="text" value="<?php echo htmlspecialchars($ApplicantName, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($ApplicantNameError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="applied_position">Applied position</label>
                <input class="form-control" id="applied_position" name="applied_position" type="text" value="<?php echo htmlspecialchars($AppliedPosition, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($AppliedPositionError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email" value="<?php echo htmlspecialchars($Email, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($EmailError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="phone">Phone</label>
                <input class="form-control" id="phone" name="phone" type="tel" value="<?php echo htmlspecialchars($Phone, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($PhoneError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
            </div>

            <div class="form-group">
              <label for="cv_file">Upload CV (PDF)</label>
              <input class="form-control" id="cv_file" name="cv_file" type="file" accept=".pdf,application/pdf" />
              <span class="error"><?php echo htmlspecialchars($CvError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>

            <div class="form-group">
              <label for="cover_letter">Cover letter</label>
              <textarea class="form-control" id="cover_letter" name="cover_letter" placeholder="Write a brief cover letter for this position"><?php echo htmlspecialchars($CoverLetter, ENT_QUOTES, "UTF-8"); ?></textarea>
            </div>

            <div class="form-group">
              <label for="portfolio_url">Portfolio URL</label>
              <input class="form-control" id="portfolio_url" name="portfolio_url" type="url" value="<?php echo htmlspecialchars($PortfolioURL, ENT_QUOTES, "UTF-8"); ?>" />
              <span class="error"><?php echo htmlspecialchars($PortfolioError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>

            <div class="form-actions">
              <button class="btn btn-primary" type="submit">Submit application</button>
              <a class="btn btn-secondary" href="job-details.php?id=<?php echo $jobId; ?>">Back to details</a>
            </div>
          </form>
        </section>
      </main>
    </div>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
