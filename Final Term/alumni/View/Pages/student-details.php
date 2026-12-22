<?php
require_once __DIR__ . "/../../Controller/DirectoryController.php";
$activeTopNav = "";
$activeSidebar = "student-list";
$studentNameText = $selectedStudent["name"] ?? "Student";
$studentInitials = getNameInitials($studentNameText);
$studentSkills = array_filter(array_map("trim", explode(",", $selectedStudent["skills"] ?? "")));
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Student Profile</title>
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
          <a href="alumni-dashboard.php">Dashboard</a> / <a href="student-list.php">Student directory</a> / <?php echo htmlspecialchars($studentNameText, ENT_QUOTES, "UTF-8"); ?>
        </div>

        <div class="page-header">
          <h1>Student profile</h1>
        </div>

        <?php if (!$selectedStudent): ?>
          <div class="empty-state">No student profile found.</div>
        <?php else: ?>
          <section class="profile-card">
            <div class="profile-header">
              <span class="profile-avatar avatar-placeholder" role="img" aria-label="<?php echo htmlspecialchars($studentNameText, ENT_QUOTES, "UTF-8"); ?> portrait"><?php echo htmlspecialchars($studentInitials, ENT_QUOTES, "UTF-8"); ?></span>
              <div class="profile-meta">
                <h2><?php echo htmlspecialchars($studentNameText, ENT_QUOTES, "UTF-8"); ?></h2>
                <p>
                  <?php
                  echo "Student • "
                    . htmlspecialchars($selectedStudent["department"] ?: "General", ENT_QUOTES, "UTF-8")
                    . " • "
                    . htmlspecialchars($selectedStudent["graduation_yr"] ? "Class of " . $selectedStudent["graduation_yr"] : "Undergraduate", ENT_QUOTES, "UTF-8");
                  ?>
                </p>
              </div>
            </div>

            <div class="profile-list">
              <div class="row">
                <div class="key">Student ID</div>
                <div><?php echo htmlspecialchars($selectedStudent["student_id"], ENT_QUOTES, "UTF-8"); ?></div>
              </div>
              <div class="row">
                <div class="key">Department</div>
                <div><?php echo htmlspecialchars($selectedStudent["department"] ?: "Not provided", ENT_QUOTES, "UTF-8"); ?></div>
              </div>
              <div class="row">
                <div class="key">Graduation year</div>
                <div><?php echo htmlspecialchars($selectedStudent["graduation_yr"] ? (string)$selectedStudent["graduation_yr"] : "Not provided", ENT_QUOTES, "UTF-8"); ?></div>
              </div>
              <div class="row">
                <div class="key">CGPA</div>
                <div><?php echo htmlspecialchars($selectedStudent["cgpa"] !== null ? (string)$selectedStudent["cgpa"] : "Not provided", ENT_QUOTES, "UTF-8"); ?></div>
              </div>
              <div class="row">
                <div class="key">Academic focus</div>
                <div><?php echo htmlspecialchars($selectedStudent["bio"] ?: "Not provided", ENT_QUOTES, "UTF-8"); ?></div>
              </div>
              <div class="row">
                <div class="key">Skills</div>
                <div class="skill-group">
                  <?php if (empty($studentSkills)): ?>
                    <span>Not provided</span>
                  <?php else: ?>
                    <?php foreach ($studentSkills as $skill): ?>
                      <span class="skill-tag"><?php echo htmlspecialchars($skill, ENT_QUOTES, "UTF-8"); ?></span>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </div>
              <div class="row">
                <div class="key">LinkedIn</div>
                <div>
                  <?php
                  $linkedinLink = $selectedStudent["linkedin"] ?: "";
                  if ($linkedinLink !== ""):
                  ?>
                    <a class="small-link" href="<?php echo htmlspecialchars($linkedinLink, ENT_QUOTES, "UTF-8"); ?>" target="_blank" rel="noreferrer"><?php echo htmlspecialchars($linkedinLink, ENT_QUOTES, "UTF-8"); ?></a>
                  <?php else: ?>
                    Not provided
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </section>
        <?php endif; ?>
      </main>
    </div>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
