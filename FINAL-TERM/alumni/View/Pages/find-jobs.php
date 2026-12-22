<?php
require_once __DIR__ . "/../../Controller/JobController.php";
$activeTopNav = "jobs";
$activeSidebar = "find-jobs";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Find Jobs</title>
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
          <a href="alumni-dashboard.php">Dashboard</a> / Job opportunities
        </div>

        <div class="page-header">
          <h1>Find jobs</h1>
          <?php if ($canManageJobs): ?>
            <a class="btn btn-primary" href="post-job.php">Post vacancy</a>
          <?php endif; ?>
        </div>

        <section class="panel">
          <div class="filter-grid">
            <div class="form-group">
              <label for="job-title-search">Job title</label>
              <input class="form-control" id="job-title-search" type="text" placeholder="Search by title" value="<?php echo htmlspecialchars($filterTitle, ENT_QUOTES, "UTF-8"); ?>" oninput="filterJobs()" />
            </div>
            <div class="form-group">
              <label for="company-search">Company</label>
              <input class="form-control" id="company-search" type="text" placeholder="Search by company" value="<?php echo htmlspecialchars($filterCompany, ENT_QUOTES, "UTF-8"); ?>" oninput="filterJobs()" />
            </div>
            <div class="form-group">
              <label for="location-filter">Location</label>
              <select id="location-filter" onchange="filterJobs()">
                <option value="">All locations</option>
                <option value="Dhaka" <?php if ($filterLocation === "Dhaka") echo "selected"; ?>>Dhaka</option>
                <option value="Chattogram" <?php if ($filterLocation === "Chattogram") echo "selected"; ?>>Chattogram</option>
                <option value="Remote" <?php if ($filterLocation === "Remote") echo "selected"; ?>>Remote</option>
              </select>
            </div>
            <div class="form-group">
              <label for="job-type-filter">Job type</label>
              <select id="job-type-filter" onchange="filterJobs()">
                <option value="">All types</option>
                <option value="Full-time" <?php if ($filterJobType === "Full-time") echo "selected"; ?>>Full-time</option>
                <option value="Part-time" <?php if ($filterJobType === "Part-time") echo "selected"; ?>>Part-time</option>
                <option value="Internship" <?php if ($filterJobType === "Internship") echo "selected"; ?>>Internship</option>
              </select>
            </div>
            <div class="form-group">
              <label for="industry-filter">Industry</label>
              <select id="industry-filter" onchange="filterJobs()">
                <option value="">All industries</option>
                <option value="Technology" <?php if ($filterIndustry === "Technology") echo "selected"; ?>>Technology</option>
                <option value="Finance" <?php if ($filterIndustry === "Finance") echo "selected"; ?>>Finance</option>
                <option value="Design" <?php if ($filterIndustry === "Design") echo "selected"; ?>>Design</option>
              </select>
            </div>
          </div>
        </section>

        <section class="card-grid card-grid--spaced" id="jobsGrid">
          <?php if (empty($publicJobs)): ?>
            <div class="empty-state">No job openings match your search.</div>
          <?php else: ?>
            <?php foreach ($publicJobs as $job): ?>
              <?php
              $skills = array_filter(array_map("trim", explode(",", $job["required_skills"] ?? "")));
              $badgeClass = ($job["work_mode"] === "Remote") ? "badge--pending" : "badge--approved";
              $badgeText = ($job["work_mode"] === "Remote") ? "Remote" : $job["job_type"];
              ?>
              <article class="job-card">
                <div class="job-header">
                  <div class="job-head">
                    <?php if (!empty($job["company_logo_path"])): ?>
                      <img src="../../<?php echo htmlspecialchars($job["company_logo_path"], ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars($job["company_name"], ENT_QUOTES, "UTF-8"); ?>" />
                    <?php else: ?>
                      <span class="company-logo <?php echo htmlspecialchars($job["company_logo_class"] ?: "company-logo--abc", ENT_QUOTES, "UTF-8"); ?>" role="img" aria-label="<?php echo htmlspecialchars($job["company_name"], ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($job["company_short_code"] ?: "JOB", ENT_QUOTES, "UTF-8"); ?></span>
                    <?php endif; ?>
                    <div>
                      <h3><?php echo htmlspecialchars($job["job_title"], ENT_QUOTES, "UTF-8"); ?></h3>
                      <div class="job-meta"><?php echo htmlspecialchars($job["company_name"] . " • " . $job["work_location"], ENT_QUOTES, "UTF-8"); ?></div>
                    </div>
                  </div>
                  <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($badgeText, ENT_QUOTES, "UTF-8"); ?></span>
                </div>
                <div class="detail-list">
                  <div><strong>Salary:</strong> <?php echo htmlspecialchars($job["salary_range"] ?: "Negotiable", ENT_QUOTES, "UTF-8"); ?></div>
                  <div><strong>Deadline:</strong> <?php echo htmlspecialchars(date("d M Y", strtotime($job["application_deadline"])), ENT_QUOTES, "UTF-8"); ?></div>
                  <div><strong>Experience:</strong> <?php echo htmlspecialchars($job["experience_level"] ?: "Not specified", ENT_QUOTES, "UTF-8"); ?></div>
                </div>
                <div class="tag-group">
                  <?php foreach (array_slice($skills, 0, 3) as $skill): ?>
                    <span class="tag"><?php echo htmlspecialchars($skill, ENT_QUOTES, "UTF-8"); ?></span>
                  <?php endforeach; ?>
                </div>
                <div class="job-actions">
                  <a class="btn btn-outline btn-sm" href="job-details.php?id=<?php echo (int)$job["id"]; ?>">View details</a>
                  <a class="btn btn-primary btn-sm" href="apply-job.php?job_id=<?php echo (int)$job["id"]; ?>">Apply now</a>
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
