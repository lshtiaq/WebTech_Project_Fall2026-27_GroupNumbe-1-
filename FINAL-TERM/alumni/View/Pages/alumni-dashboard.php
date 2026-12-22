<?php
require_once __DIR__ . "/../../Controller/DashboardController.php";
$activeTopNav = "home";
$activeSidebar = "dashboard";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Alumni Dashboard</title>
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
          <a href="alumni-dashboard.php">Dashboard</a> / Overview
        </div>

        <div class="page-header">
          <h1>Alumni dashboard</h1>
          <?php if ($canManageJobs): ?>
            <a class="btn btn-primary" href="post-job.php">+ Post vacancy</a>
          <?php endif; ?>
        </div>

        <?php if (isset($_GET["error"]) && $_GET["error"] === "employed_only"): ?>
          <div class="alert-box alert-box--error" role="alert">
            Only employed alumni can post or manage job vacancies.
          </div>
        <?php endif; ?>

        <section class="stats-grid" aria-label="Overview statistics">
          <article class="stat-card">
            <div>
              <div class="stat-number"><?php echo $studentConnectionsCount; ?></div>
              <div class="stat-label">Student Connections</div>
            </div>
          </article>
          <article class="stat-card">
            <div>
              <div class="stat-number"><?php echo $activeJobsCount; ?></div>
              <div class="stat-label">Active Jobs</div>
            </div>
          </article>
          <article class="stat-card">
            <div>
              <div class="stat-number"><?php echo $applicationsCount; ?></div>
              <div class="stat-label">Applications</div>
            </div>
          </article>
        </section>

        <section class="section-grid section-grid--spaced">
          <article class="section-card" id="recent-activity">
            <div class="section-header">
              <h2>Recent activity</h2>
            </div>
            <ul class="list-features">
              <?php if (empty($recentNotifications)): ?>
                <li><span>No recent activity yet</span></li>
              <?php else: ?>
                <?php foreach ($recentNotifications as $item): ?>
                  <li>
                    <span><?php echo htmlspecialchars($item["title"], ENT_QUOTES, "UTF-8"); ?></span>
                    <span class="badge <?php echo htmlspecialchars($item["badge_class"], ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($item["time_label"], ENT_QUOTES, "UTF-8"); ?></span>
                  </li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
          </article>

          <?php if ($canManageJobs): ?>
            <article class="section-card">
              <div class="section-header">
                <h2>My posted jobs</h2>
                <a class="small-link" href="manage-jobs.php">Manage all</a>
              </div>
              <ul class="list-features">
                <?php if (empty($myPostedJobs)): ?>
                  <li><span>No jobs posted yet</span></li>
                <?php else: ?>
                  <?php foreach ($myPostedJobs as $job): ?>
                    <li>
                      <span><?php echo htmlspecialchars($job["job_title"], ENT_QUOTES, "UTF-8"); ?></span>
                      <span class="badge <?php echo getStatusBadgeClass($job["status"]); ?>"><?php echo htmlspecialchars($job["status"], ENT_QUOTES, "UTF-8"); ?></span>
                    </li>
                  <?php endforeach; ?>
                <?php endif; ?>
              </ul>
            </article>
          <?php endif; ?>

          <article class="section-card">
            <div class="section-header">
              <h2>Quick links</h2>
            </div>
            <ul class="list-features">
              <li><a href="alumni-profile.php">Update profile</a><span>&rarr;</span></li>
              <li><a href="student-list.php">Browse student directory</a><span>&rarr;</span></li>
              <li><a href="find-jobs.php">Explore opportunities</a><span>&rarr;</span></li>
            </ul>
          </article>
        </section>
      </main>
    </div>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
