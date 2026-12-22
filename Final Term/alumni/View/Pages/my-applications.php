<?php
require_once __DIR__ . "/../../Controller/ApplicationController.php";
$activeTopNav = "jobs";
$activeSidebar = "my-applications";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | My Applications</title>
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
          <a href="alumni-dashboard.php">Dashboard</a> / Applications
        </div>

        <div class="page-header">
          <h1>Submitted applications</h1>
        </div>

        <?php if ($ApplicationMessage !== ""): ?>
          <div class="alert-box" role="alert">
            <?php echo htmlspecialchars($ApplicationMessage, ENT_QUOTES, "UTF-8"); ?>
          </div>
        <?php endif; ?>

        <section class="table-card">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Company</th>
                  <th>Position</th>
                  <th>Application date</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($applications)): ?>
                  <tr>
                    <td colspan="5">You have not submitted any applications yet.</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($applications as $app): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($app["company_name"] ?: "Company", ENT_QUOTES, "UTF-8"); ?></td>
                      <td><?php echo htmlspecialchars($app["applied_position"], ENT_QUOTES, "UTF-8"); ?></td>
                      <td><?php echo htmlspecialchars(date("d M Y", strtotime($app["applied_at"])), ENT_QUOTES, "UTF-8"); ?></td>
                      <td><span class="badge <?php echo getStatusBadgeClass($app["status"]); ?>"><?php echo htmlspecialchars($app["status"], ENT_QUOTES, "UTF-8"); ?></span></td>
                      <td><a class="small-link" href="job-details.php?id=<?php echo (int)$app["job_id"]; ?>">View details</a></td>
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
