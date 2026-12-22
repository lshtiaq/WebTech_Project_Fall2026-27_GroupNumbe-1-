<?php
require_once __DIR__ . "/../../Controller/JobController.php";
$activeTopNav = "jobs";
$activeSidebar = "find-jobs";
$skills = array_filter(array_map("trim", explode(",", $jobDetail["required_skills"] ?? "")));
$respLines = array_filter(array_map("trim", preg_split("/\r\n|\r|\n/", $jobDetail["responsibilities"] ?? "")));
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Job Details</title>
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
          <a href="alumni-dashboard.php">Dashboard</a> / <a href="find-jobs.php">Find jobs</a> / Job details
        </div>

        <?php if (!$jobDetail): ?>
          <div class="empty-state">Job not found.</div>
        <?php else: ?>
          <div class="app-hero">
            <div class="job-detail-hero">
              <div class="company-logo-box">
                <?php if (!empty($jobDetail["company_logo_path"])): ?>
                  <img src="../../<?php echo htmlspecialchars($jobDetail["company_logo_path"], ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars($jobDetail["company_name"], ENT_QUOTES, "UTF-8"); ?>" />
                <?php else: ?>
                  <span class="company-logo <?php echo htmlspecialchars($jobDetail["company_logo_class"] ?: "company-logo--abc", ENT_QUOTES, "UTF-8"); ?>" role="img" aria-label="<?php echo htmlspecialchars($jobDetail["company_name"], ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($jobDetail["company_short_code"] ?: "JOB", ENT_QUOTES, "UTF-8"); ?></span>
                <?php endif; ?>
              </div>
              <div>
                <h2><?php echo htmlspecialchars($jobDetail["job_title"], ENT_QUOTES, "UTF-8"); ?></h2>
                <p><?php echo htmlspecialchars($jobDetail["company_name"] . " • " . ($jobDetail["company_address"] ?: $jobDetail["work_location"]), ENT_QUOTES, "UTF-8"); ?></p>
              </div>
              <a class="btn btn-primary" href="apply-job.php?job_id=<?php echo (int)$jobDetail["id"]; ?>">Apply now</a>
            </div>
          </div>

          <section class="dual-panel">
            <article class="panel">
              <div class="section-header">
                <h2>Job overview</h2>
              </div>
              <div class="detail-list">
                <div><strong>Job type:</strong> <?php echo htmlspecialchars($jobDetail["job_type"], ENT_QUOTES, "UTF-8"); ?></div>
                <div><strong>Location:</strong> <?php echo htmlspecialchars($jobDetail["work_location"], ENT_QUOTES, "UTF-8"); ?></div>
                <div><strong>Salary:</strong> <?php echo htmlspecialchars($jobDetail["salary_range"] ?: "Negotiable", ENT_QUOTES, "UTF-8"); ?></div>
                <div><strong>Deadline:</strong> <?php echo htmlspecialchars(date("d M Y", strtotime($jobDetail["application_deadline"])), ENT_QUOTES, "UTF-8"); ?></div>
                <div><strong>Experience:</strong> <?php echo htmlspecialchars($jobDetail["experience_level"] ?: "Not specified", ENT_QUOTES, "UTF-8"); ?></div>
              </div>
            </article>

            <article class="panel">
              <div class="section-header">
                <h2>Company information</h2>
              </div>
              <div class="detail-list">
                <div><strong>Company:</strong> <?php echo htmlspecialchars($jobDetail["company_name"], ENT_QUOTES, "UTF-8"); ?></div>
                <div><strong>Industry:</strong> <?php echo htmlspecialchars($jobDetail["industry"] ?: "Not specified", ENT_QUOTES, "UTF-8"); ?></div>
                <div><strong>Website:</strong> <?php echo htmlspecialchars($jobDetail["company_website"] ?: "Not specified", ENT_QUOTES, "UTF-8"); ?></div>
                <div><strong>Email:</strong> <?php echo htmlspecialchars($jobDetail["company_email"] ?: "Not specified", ENT_QUOTES, "UTF-8"); ?></div>
              </div>
            </article>
          </section>

          <section class="panel mt-20">
            <div class="section-header">
              <h2>Job description</h2>
            </div>
            <p><?php echo nl2br(htmlspecialchars($jobDetail["job_description"], ENT_QUOTES, "UTF-8")); ?></p>

            <?php if (!empty($respLines)): ?>
              <h3>Responsibilities</h3>
              <ul>
                <?php foreach ($respLines as $line): ?>
                  <li><?php echo htmlspecialchars($line, ENT_QUOTES, "UTF-8"); ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>

            <?php if (!empty($jobDetail["educational_requirements"])): ?>
              <h3>Educational requirements</h3>
              <p><?php echo nl2br(htmlspecialchars($jobDetail["educational_requirements"], ENT_QUOTES, "UTF-8")); ?></p>
            <?php endif; ?>

            <h3>Skills</h3>
            <div class="skill-group">
              <?php foreach ($skills as $skill): ?>
                <span class="skill-tag"><?php echo htmlspecialchars($skill, ENT_QUOTES, "UTF-8"); ?></span>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endif; ?>
      </main>
    </div>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
