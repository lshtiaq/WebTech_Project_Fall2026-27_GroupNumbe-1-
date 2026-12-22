<?php
require_once __DIR__ . "/../../Controller/NotificationController.php";
$activeTopNav = "notifications";
$activeSidebar = "";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Notifications</title>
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
          <a href="alumni-dashboard.php">Dashboard</a> / Notifications
        </div>
        <div class="page-header">
          <h1>Notifications</h1>
        </div>

        <section class="section-card" aria-label="Recent notifications">
          <div class="section-header">
            <h2>Recent activity</h2>
          </div>
          <ul class="list-features notification-list">
            <?php if (empty($notifications)): ?>
              <li>
                <div>
                  <strong>No notifications yet</strong>
                  <p>New activity on your jobs and profile will appear here.</p>
                </div>
              </li>
            <?php else: ?>
              <?php foreach ($notifications as $item): ?>
                <li>
                  <div>
                    <strong><?php echo htmlspecialchars($item["title"], ENT_QUOTES, "UTF-8"); ?></strong>
                    <p><?php echo htmlspecialchars($item["description"], ENT_QUOTES, "UTF-8"); ?></p>
                  </div>
                  <time><?php echo htmlspecialchars($item["time_label"], ENT_QUOTES, "UTF-8"); ?></time>
                </li>
              <?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </section>
      </main>
    </div>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
