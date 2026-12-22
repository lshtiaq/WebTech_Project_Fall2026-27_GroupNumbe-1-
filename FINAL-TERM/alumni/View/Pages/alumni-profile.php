<?php
require_once __DIR__ . "/../../Controller/ProfileController.php";
$activeTopNav = "";
$activeSidebar = "profile";
$profileInitials = getNameInitials($FullName);
$skillsArray = array_filter(array_map("trim", explode(",", $Skills)));
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | My Profile</title>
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
          <a href="alumni-dashboard.php">Dashboard</a> / Profile
        </div>

        <div class="page-header">
          <h1>Profile overview</h1>
          <?php if ($isOwnProfile): ?>
            <a class="btn btn-primary" href="edit-profile.php">Edit profile</a>
          <?php endif; ?>
        </div>

        <?php if ($Message !== ""): ?>
          <div class="alert-box<?php echo $MessageType === "error" ? " alert-box--error" : ""; ?>" role="alert">
            <?php echo htmlspecialchars($Message, ENT_QUOTES, "UTF-8"); ?>
          </div>
        <?php endif; ?>

        <section class="profile-card">
          <div class="profile-header">
            <?php if ($ProfileImage !== ""): ?>
              <img class="profile-avatar" src="../../<?php echo htmlspecialchars($ProfileImage, ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars($FullName, ENT_QUOTES, "UTF-8"); ?>" />
            <?php else: ?>
              <span class="profile-avatar avatar-placeholder" role="img" aria-label="Alumni Photo"><?php echo htmlspecialchars($profileInitials, ENT_QUOTES, "UTF-8"); ?></span>
            <?php endif; ?>
            <div class="profile-meta">
              <h2><?php echo htmlspecialchars($FullName, ENT_QUOTES, "UTF-8"); ?></h2>
              <p>
                <?php
                $subtitle = ($JobTitle !== "" ? $JobTitle : "Alumni Member");
                if ($CompanyName !== "") {
                    $subtitle .= " at " . $CompanyName;
                }
                if ($Department !== "") {
                    $subtitle .= " • " . $Department;
                }
                echo htmlspecialchars($subtitle, ENT_QUOTES, "UTF-8");
                ?>
              </p>
            </div>
          </div>

          <div class="profile-list">
            <div class="row">
              <div class="key">Alumni ID</div>
              <div><?php echo htmlspecialchars($AlumniID, ENT_QUOTES, "UTF-8"); ?></div>
            </div>
            <div class="row">
              <div class="key">Department</div>
              <div><?php echo htmlspecialchars($Department, ENT_QUOTES, "UTF-8"); ?></div>
            </div>
            <div class="row">
              <div class="key">Graduation year</div>
              <div><?php echo htmlspecialchars($GraduationYear, ENT_QUOTES, "UTF-8"); ?></div>
            </div>
            <div class="row">
              <div class="key">CGPA</div>
              <div><?php echo htmlspecialchars($CGPA !== "" ? $CGPA : "Not provided", ENT_QUOTES, "UTF-8"); ?></div>
            </div>
            <div class="row">
              <div class="key">Current role</div>
              <div><?php echo htmlspecialchars($JobTitle !== "" ? $JobTitle : "Not provided", ENT_QUOTES, "UTF-8"); ?></div>
            </div>
            <div class="row">
              <div class="key">Company</div>
              <div><?php echo htmlspecialchars($CompanyName !== "" ? $CompanyName : "Not provided", ENT_QUOTES, "UTF-8"); ?></div>
            </div>
            <div class="row">
              <div class="key">Location</div>
              <div><?php echo htmlspecialchars($Location !== "" ? $Location : "Not provided", ENT_QUOTES, "UTF-8"); ?></div>
            </div>
            <div class="row">
              <div class="key">Professional bio</div>
              <div><?php echo htmlspecialchars($ProfessionalBio !== "" ? $ProfessionalBio : "Not provided", ENT_QUOTES, "UTF-8"); ?></div>
            </div>
            <div class="row">
              <div class="key">Skills</div>
              <div class="skill-group">
                <?php if (empty($skillsArray)): ?>
                  <span>Not provided</span>
                <?php else: ?>
                  <?php foreach ($skillsArray as $skill): ?>
                    <span class="skill-tag"><?php echo htmlspecialchars($skill, ENT_QUOTES, "UTF-8"); ?></span>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
            <div class="row">
              <div class="key">LinkedIn</div>
              <div>
                <?php if ($LinkedInURL !== ""): ?>
                  <a class="small-link" href="<?php echo htmlspecialchars($LinkedInURL, ENT_QUOTES, "UTF-8"); ?>" target="_blank" rel="noreferrer"><?php echo htmlspecialchars($LinkedInURL, ENT_QUOTES, "UTF-8"); ?></a>
                <?php else: ?>
                  Not provided
                <?php endif; ?>
              </div>
            </div>
          </div>
        </section>
      </main>
    </div>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
