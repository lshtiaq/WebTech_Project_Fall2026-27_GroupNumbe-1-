<?php
require_once __DIR__ . "/../../Controller/DirectoryController.php";
$activeTopNav = "";
$activeSidebar = "student-list";
$featuredStudentId = !empty($studentList) ? (int)$studentList[0]["id"] : 0;
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Student Directory</title>
    <link rel="stylesheet" href="../Design/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="icon" href="../Assets/aiub-favicon.png" type="image/png" />
    <script src="../JS/script.js?v=<?php echo filemtime(__DIR__ . "/../JS/script.js"); ?>" defer></script>
  </head>
  <body>
    <?php require __DIR__ . "/../Includes/header.php"; ?>

    <div class="dashboard-shell">
      <?php require __DIR__ . "/../Includes/sidebar.php"; ?>

      <main class="dashboard-main">
        <div class="breadcrumbs">
          <a href="alumni-dashboard.php">Dashboard</a> / Student directory
        </div>

        <div class="page-header">
          <h1>Student directory</h1>
        </div>

        <section class="panel">
          <form method="get" action="" onsubmit="filterStudents(); return false;">
            <div class="section-toolbar">
              <div class="search-box">
                <span>&#128270;</span>
                <input id="student-search" name="search" type="search" placeholder="Search by name or student ID" aria-label="Search students" value="<?php echo htmlspecialchars($studentSearch, ENT_QUOTES, "UTF-8"); ?>" oninput="filterStudents()" />
              </div>
              <a class="btn btn-primary" href="student-details.php<?php echo $featuredStudentId > 0 ? "?id=" . $featuredStudentId : ""; ?>">View featured profile</a>
            </div>

            <div class="filter-grid">
              <div class="form-group">
                <label for="student-name">Student name</label>
                <input class="form-control" id="student-name" name="student_name" type="text" placeholder="Type a name" value="<?php echo htmlspecialchars($studentName, ENT_QUOTES, "UTF-8"); ?>" oninput="filterStudents()" />
              </div>
              <div class="form-group">
                <label for="student-id">Student ID</label>
                <input class="form-control" id="student-id" name="student_id" type="text" placeholder="24-XXXXX-1" value="<?php echo htmlspecialchars($studentIdFilter, ENT_QUOTES, "UTF-8"); ?>" oninput="filterStudents()" />
              </div>
              <div class="form-group">
                <label for="department-filter">Department</label>
                <select id="department-filter" name="department" onchange="filterStudents()">
                  <option value="">All departments</option>
                  <option value="CSE" <?php if ($studentDept === "CSE") echo "selected"; ?>>CSE</option>
                  <option value="CS" <?php if ($studentDept === "CS") echo "selected"; ?>>CS</option>
                  <option value="EEE" <?php if ($studentDept === "EEE") echo "selected"; ?>>EEE</option>
                  <option value="BBA" <?php if ($studentDept === "BBA") echo "selected"; ?>>BBA</option>
                  <option value="Architecture" <?php if ($studentDept === "Architecture") echo "selected"; ?>>Architecture</option>
                </select>
              </div>
              <div class="form-group">
                <label for="skills-filter">Skills</label>
                <select id="skills-filter" name="skills" onchange="filterStudents()">
                  <option value="">All skills</option>
                  <option value="Frontend" <?php if ($studentSkill === "Frontend") echo "selected"; ?>>Frontend</option>
                  <option value="UI/UX" <?php if ($studentSkill === "UI/UX") echo "selected"; ?>>UI/UX</option>
                  <option value="Data" <?php if ($studentSkill === "Data") echo "selected"; ?>>Data Science</option>
                  <option value="Networking" <?php if ($studentSkill === "Networking") echo "selected"; ?>>Networking</option>
                </select>
              </div>
            </div>
          </form>
        </section>

        <section class="card-grid card-grid--spaced" id="studentGrid">
          <?php if (empty($studentList)): ?>
            <div class="empty-state">No students match your filter.</div>
          <?php else: ?>
            <?php foreach ($studentList as $student): ?>
              <?php
              $initials = getNameInitials($student["name"] ?? "");
              $dept = $student["department"] ?: "General";
              $gradYear = $student["graduation_yr"] ? "Class of " . $student["graduation_yr"] : "Current Student";
              $cgpa = $student["cgpa"] !== null ? "CGPA " . $student["cgpa"] : "CGPA N/A";
              $skills = array_filter(array_map("trim", explode(",", $student["skills"] ?? "")));
              ?>
              <article class="student-card">
                <div class="student-header">
                  <div class="student-head">
                    <span class="avatar-placeholder" role="img" aria-label="<?php echo htmlspecialchars($student["name"], ENT_QUOTES, "UTF-8"); ?> profile"><?php echo htmlspecialchars($initials, ENT_QUOTES, "UTF-8"); ?></span>
                    <div>
                      <h3><?php echo htmlspecialchars($student["name"], ENT_QUOTES, "UTF-8"); ?></h3>
                      <div class="student-meta">Student ID: <?php echo htmlspecialchars($student["student_id"], ENT_QUOTES, "UTF-8"); ?></div>
                    </div>
                  </div>
                </div>
                <div class="student-meta"><?php echo htmlspecialchars($dept . " • " . $gradYear . " • " . $cgpa, ENT_QUOTES, "UTF-8"); ?></div>
                <div class="skill-group">
                  <?php foreach (array_slice($skills, 0, 3) as $skill): ?>
                    <span class="skill-tag"><?php echo htmlspecialchars($skill, ENT_QUOTES, "UTF-8"); ?></span>
                  <?php endforeach; ?>
                </div>
                <div class="student-actions">
                  <a class="btn btn-outline btn-sm" href="student-details.php?id=<?php echo (int)$student["id"]; ?>">View profile</a>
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
