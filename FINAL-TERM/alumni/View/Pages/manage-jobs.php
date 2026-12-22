<?php
require_once __DIR__ . "/../../Controller/JobController.php";
$activeTopNav = "";
$activeSidebar = "manage-jobs";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Manage Jobs</title>
    <link rel="stylesheet" href="../Design/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="icon" href="../Assets/aiub-favicon.png" type="image/png" />
    <script src="../JS/script.js" defer></script>
  </head>
  <body>
    <?php require __DIR__ . "/../Includes/header.php"; ?>

    <div class="dashboard-shell">
      <?php require __DIR__ . "/../Includes/sidebar.php"; ?>

      <main class="dashboard-main">
        <div class="breadcrumbs">
          <a href="alumni-dashboard.php">Dashboard</a> / Manage job posts
        </div>

        <div class="page-header">
          <h1>Manage job posts</h1>
          <a class="btn btn-primary" href="post-job.php">+ New vacancy</a>
        </div>

        <?php if ($JobMessage !== ""): ?>
          <div class="alert-box" role="alert">
            <?php echo htmlspecialchars($JobMessage, ENT_QUOTES, "UTF-8"); ?>
          </div>
        <?php endif; ?>

        <section class="panel">
          <div class="filter-grid filter-grid--single">
            <div class="form-group">
              <label for="status-filter">Filter by status</label>
              <select id="status-filter" onchange="filterManagedJobs()">
                <option value="">All statuses</option>
                <option value="Draft" <?php if ($filterStatus === "Draft") echo "selected"; ?>>Draft</option>
                <option value="Approved" <?php if ($filterStatus === "Approved") echo "selected"; ?>>Approved</option>
                <option value="Rejected" <?php if ($filterStatus === "Rejected") echo "selected"; ?>>Rejected</option>
                <option value="Closed" <?php if ($filterStatus === "Closed") echo "selected"; ?>>Closed</option>
              </select>
            </div>
          </div>
        </section>

        <section class="table-card table-card--spaced">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Job title</th>
                  <th>Company</th>
                  <th>Posting date</th>
                  <th>Deadline</th>
                  <th>Vacancies</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="managedJobsBody">
                <?php if (empty($managedJobs)): ?>
                  <tr>
                    <td colspan="7">No job posts found.</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($managedJobs as $job): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($job["job_title"], ENT_QUOTES, "UTF-8"); ?></td>
                      <td><?php echo htmlspecialchars($job["company_name"], ENT_QUOTES, "UTF-8"); ?></td>
                      <td><?php echo htmlspecialchars(date("d M Y", strtotime($job["posted_date"])), ENT_QUOTES, "UTF-8"); ?></td>
                      <td><?php echo htmlspecialchars(date("d M Y", strtotime($job["application_deadline"])), ENT_QUOTES, "UTF-8"); ?></td>
                      <td><?php echo (int)$job["vacancies"]; ?></td>
                      <td><span class="badge <?php echo getStatusBadgeClass($job["status"]); ?>"><?php echo htmlspecialchars($job["status"], ENT_QUOTES, "UTF-8"); ?></span></td>
                      <td class="inline-actions">
                        <a class="btn btn-secondary btn-sm" href="job-details.php?id=<?php echo (int)$job["id"]; ?>">View</a>
                        <a class="btn btn-outline btn-sm" href="post-job.php?edit=<?php echo (int)$job["id"]; ?>">Edit</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </div>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
