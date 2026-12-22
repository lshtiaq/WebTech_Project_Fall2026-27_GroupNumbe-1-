<?php
require_once __DIR__ . "/../../Controller/DirectoryController.php";
$activeTopNav = "";
$activeSidebar = "alumni-directory";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Alumni Directory</title>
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
          <a href="alumni-dashboard.php">Dashboard</a> / Alumni directory
        </div>

        <div class="page-header">
          <h1>Alumni directory</h1>
          <p>Connect with AIUB graduates across industries and career paths.</p>
        </div>

        <section class="panel">
          <div class="section-toolbar">
            <div class="search-box">
              <span>&#128270;</span>
              <input id="alumni-search" type="search" placeholder="Search alumni by name, role, or company" aria-label="Search alumni" value="<?php echo htmlspecialchars($alumniSearch, ENT_QUOTES, "UTF-8"); ?>" oninput="filterAlumni()" />
            </div>
          </div>
          <div class="filter-grid filter-grid--three">
            <div class="form-group">
              <label for="alumni-department">Department</label>
              <select id="alumni-department" name="department" onchange="filterAlumni()">
                <option value="">All departments</option>
                <option value="CSE" <?php if ($alumniDept === "CSE") echo "selected"; ?>>Computer Science &amp; Engineering</option>
                <option value="EEE" <?php if ($alumniDept === "EEE") echo "selected"; ?>>Electrical &amp; Electronic Engineering</option>
                <option value="BBA" <?php if ($alumniDept === "BBA") echo "selected"; ?>>Business Administration</option>
                <option value="Architecture" <?php if ($alumniDept === "Architecture") echo "selected"; ?>>Architecture</option>
              </select>
            </div>
            <div class="form-group">
              <label for="graduation-year">Graduation year</label>
              <select id="graduation-year" name="graduation_year" onchange="filterAlumni()">
                <option value="">All years</option>
                <option value="2024" <?php if ($alumniYear === "2024") echo "selected"; ?>>2024</option>
                <option value="2023" <?php if ($alumniYear === "2023") echo "selected"; ?>>2023</option>
                <option value="2022" <?php if ($alumniYear === "2022") echo "selected"; ?>>2022</option>
                <option value="2021" <?php if ($alumniYear === "2021") echo "selected"; ?>>2021</option>
              </select>
            </div>
            <div class="form-group">
              <label for="alumni-industry">Industry</label>
              <select id="alumni-industry" name="industry" onchange="filterAlumni()">
                <option value="">All industries</option>
                <option value="Technology" <?php if ($alumniIndustry === "Technology") echo "selected"; ?>>Technology</option>
                <option value="Finance" <?php if ($alumniIndustry === "Finance") echo "selected"; ?>>Finance</option>
                <option value="Telecommunications" <?php if ($alumniIndustry === "Telecommunications") echo "selected"; ?>>Telecommunications</option>
                <option value="Design" <?php if ($alumniIndustry === "Design") echo "selected"; ?>>Design</option>
              </select>
            </div>
          </div>
        </section>

        <section class="card-grid card-grid--spaced" id="alumniGrid" aria-label="Alumni profiles">
          <?php if (empty($alumniList)): ?>
            <div class="empty-state">No alumni profiles match your filter.</div>
          <?php else: ?>
            <?php foreach ($alumniList as $alumnus): ?>
              <?php
              $initials = getNameInitials($alumnus["full_name"] ?? "");
              $roleLine = ($alumnus["job_title"] ?: "Alumni Member") . ($alumnus["company_name"] ? " at " . $alumnus["company_name"] : "");
              $skills = array_filter(array_map("trim", explode(",", $alumnus["skills"] ?? "")));
              ?>
              <article class="student-card">
                <div class="student-head">
                  <?php if (!empty($alumnus["profile_image"])): ?>
                    <img class="avatar-img" src="../../<?php echo htmlspecialchars($alumnus["profile_image"], ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars($alumnus["full_name"], ENT_QUOTES, "UTF-8"); ?>" />
                  <?php else: ?>
                    <span class="avatar-placeholder" role="img" aria-label="<?php echo htmlspecialchars($alumnus["full_name"], ENT_QUOTES, "UTF-8"); ?> profile"><?php echo htmlspecialchars($initials, ENT_QUOTES, "UTF-8"); ?></span>
                  <?php endif; ?>
                  <div>
                    <h3><?php echo htmlspecialchars($alumnus["full_name"], ENT_QUOTES, "UTF-8"); ?></h3>
                    <div class="student-meta"><?php echo htmlspecialchars($roleLine, ENT_QUOTES, "UTF-8"); ?></div>
                  </div>
                </div>
                <div class="student-meta">
                  <?php
                  echo htmlspecialchars($alumnus["department"], ENT_QUOTES, "UTF-8")
                    . " • Class of " . htmlspecialchars((string)$alumnus["graduation_year"], ENT_QUOTES, "UTF-8")
                    . (!empty($alumnus["location"]) ? " • " . htmlspecialchars($alumnus["location"], ENT_QUOTES, "UTF-8") : "");
                  ?>
                </div>
                <div class="skill-group">
                  <?php foreach (array_slice($skills, 0, 3) as $skill): ?>
                    <span class="skill-tag"><?php echo htmlspecialchars($skill, ENT_QUOTES, "UTF-8"); ?></span>
                  <?php endforeach; ?>
                </div>
                <div class="student-actions">
                  <a class="btn btn-outline btn-sm" href="alumni-profile.php?id=<?php echo (int)$alumnus["id"]; ?>">View profile</a>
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
