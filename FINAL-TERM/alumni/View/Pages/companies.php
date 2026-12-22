<?php
require_once __DIR__ . "/../../Controller/NotificationController.php";
$activeTopNav = "companies";
$activeSidebar = "";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Companies</title>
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
          <a href="alumni-dashboard.php">Dashboard</a> / Companies
        </div>

        <div class="page-header">
          <h1>Featured companies</h1>
          <a class="btn btn-primary" href="find-jobs.php">View job openings</a>
        </div>

        <section class="card-grid card-grid--spaced">
          <?php if (empty($companies)): ?>
            <div class="empty-state">No featured companies found.</div>
          <?php else: ?>
            <?php foreach ($companies as $company): ?>
              <?php $tags = array_filter(array_map("trim", explode(",", $company["tags"] ?? ""))); ?>
              <article class="student-card">
                <div class="student-header">
                  <div class="student-head">
                    <span class="company-logo <?php echo htmlspecialchars($company["logo_class"] ?: "company-logo--abc", ENT_QUOTES, "UTF-8"); ?>" role="img" aria-label="<?php echo htmlspecialchars($company["name"], ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($company["short_code"], ENT_QUOTES, "UTF-8"); ?></span>
                    <div>
                      <h3><?php echo htmlspecialchars($company["name"], ENT_QUOTES, "UTF-8"); ?></h3>
                      <div class="student-meta"><?php echo htmlspecialchars($company["tagline"] ?: $company["industry"], ENT_QUOTES, "UTF-8"); ?></div>
                    </div>
                  </div>
                </div>
                <div class="student-meta"><?php echo htmlspecialchars($company["location"] . " • " . $company["employee_count"], ENT_QUOTES, "UTF-8"); ?></div>
                <div class="skill-group">
                  <?php foreach ($tags as $tag): ?>
                    <span class="skill-tag"><?php echo htmlspecialchars($tag, ENT_QUOTES, "UTF-8"); ?></span>
                  <?php endforeach; ?>
                </div>
                <div class="company-extra-details" id="company-details-<?php echo (int)$company["id"]; ?>">
                  <div><strong>Industry:</strong> <?php echo htmlspecialchars($company["industry"] ?: "Not specified", ENT_QUOTES, "UTF-8"); ?></div>
                  <div><strong>Website:</strong> <?php echo htmlspecialchars($company["website"] ?: "Not specified", ENT_QUOTES, "UTF-8"); ?></div>
                  <div><strong>Email:</strong> <?php echo htmlspecialchars($company["email"] ?: "Not specified", ENT_QUOTES, "UTF-8"); ?></div>
                </div>
                <div class="student-actions">
                  <a class="btn btn-outline btn-sm" href="find-jobs.php?company=<?php echo urlencode($company["name"]); ?>">Open roles</a>
                  <button class="btn btn-primary btn-sm" type="button" onclick="toggleCompanyDetails(<?php echo (int)$company["id"]; ?>)">View company</button>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </section>
      </main>
    </div>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
