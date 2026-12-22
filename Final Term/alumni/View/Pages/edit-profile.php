<?php
require_once __DIR__ . "/../../Controller/ProfileController.php";
$activeTopNav = "";
$activeSidebar = "edit-profile";
$profileInitials = getNameInitials($FullName);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Edit Profile</title>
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
          <a href="alumni-dashboard.php">Dashboard</a> / <a href="alumni-profile.php">Profile</a> / Edit profile
        </div>

        <div class="page-header">
          <h1>Edit your profile</h1>
        </div>

        <?php if ($Message !== ""): ?>
          <div class="alert-box<?php echo $MessageType === "error" ? " alert-box--error" : ""; ?>" role="alert">
            <?php echo htmlspecialchars($Message, ENT_QUOTES, "UTF-8"); ?>
          </div>
        <?php endif; ?>

        <section class="panel">
          <form class="form-layout" action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="update_profile" value="1" />

            <div class="profile-header">
              <?php if ($ProfileImage !== ""): ?>
                <img class="profile-avatar" src="../../<?php echo htmlspecialchars($ProfileImage, ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars($FullName, ENT_QUOTES, "UTF-8"); ?>" />
              <?php else: ?>
                <span class="profile-avatar avatar-placeholder" role="img" aria-label="Alumni Photo"><?php echo htmlspecialchars($profileInitials, ENT_QUOTES, "UTF-8"); ?></span>
              <?php endif; ?>
              <div>
                <h2 class="profile-title">Profile photo</h2>
                <input class="sr-only profile-photo-input" type="file" id="profile-image" name="profile_image" accept="image/*" />
                <label class="btn btn-primary btn-sm profile-photo-upload" for="profile-image">Upload a new photo</label>
                <span class="error"><?php echo htmlspecialchars($PhotoError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
            </div>

            <div class="form-grid">
              <div class="form-group">
                <label for="full_name">Full name</label>
                <input class="form-control" id="full_name" name="full_name" type="text" value="<?php echo htmlspecialchars($FullName, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($FullNameError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="email">Email address</label>
                <input class="form-control" id="email" name="email" type="email" value="<?php echo htmlspecialchars($Email, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($EmailError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="phone">Phone</label>
                <input class="form-control" id="phone" name="phone" type="tel" value="<?php echo htmlspecialchars($Phone, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($PhoneError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="linkedin_url">LinkedIn URL</label>
                <input class="form-control" id="linkedin_url" name="linkedin_url" type="url" value="<?php echo htmlspecialchars($LinkedInURL, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($LinkedInURLError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="alumni_id">Alumni ID</label>
                <input class="form-control" id="alumni_id" name="alumni_id" type="text" value="<?php echo htmlspecialchars($AlumniID, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($AlumniIDError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="department">Department</label>
                <select id="department" name="department">
                  <option value="CSE" <?php if ($Department === "CSE") echo "selected"; ?>>CSE</option>
                  <option value="EEE" <?php if ($Department === "EEE") echo "selected"; ?>>EEE</option>
                  <option value="BBA" <?php if ($Department === "BBA") echo "selected"; ?>>BBA</option>
                  <option value="Architecture" <?php if ($Department === "Architecture") echo "selected"; ?>>Architecture</option>
                  <option value="English" <?php if ($Department === "English") echo "selected"; ?>>English</option>
                </select>
                <span class="error"><?php echo htmlspecialchars($DepartmentError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="graduation_year">Graduation year</label>
                <input class="form-control" id="graduation_year" name="graduation_year" type="number" min="2000" max="2035" value="<?php echo htmlspecialchars($GraduationYear, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($GraduationYearError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="cgpa">CGPA</label>
                <input class="form-control" id="cgpa" name="cgpa" type="number" step="0.01" min="0" max="4" value="<?php echo htmlspecialchars($CGPA, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($CGPAError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="employment_status">Employment status</label>
                <select id="employment_status" name="employment_status">
                  <option value="Employed" <?php if ($EmploymentStatus === "Employed") echo "selected"; ?>>Employed</option>
                  <option value="Self-employed" <?php if ($EmploymentStatus === "Self-employed") echo "selected"; ?>>Self-employed</option>
                  <option value="Seeking opportunities" <?php if ($EmploymentStatus === "Seeking opportunities") echo "selected"; ?>>Seeking opportunities</option>
                  <option value="Student" <?php if ($EmploymentStatus === "Student") echo "selected"; ?>>Student</option>
                </select>
                <span class="error"><?php echo htmlspecialchars($EmploymentStatusError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="job_title">Current job title</label>
                <input class="form-control" id="job_title" name="job_title" type="text" value="<?php echo htmlspecialchars($JobTitle, ENT_QUOTES, "UTF-8"); ?>" />
              </div>
              <div class="form-group">
                <label for="company_name">Company name</label>
                <input class="form-control" id="company_name" name="company_name" type="text" value="<?php echo htmlspecialchars($CompanyName, ENT_QUOTES, "UTF-8"); ?>" />
              </div>
              <div class="form-group">
                <label for="location">Work location</label>
                <input class="form-control" id="location" name="location" type="text" value="<?php echo htmlspecialchars($Location, ENT_QUOTES, "UTF-8"); ?>" />
              </div>
            </div>

            <div class="form-group">
              <label for="professional_bio">Professional bio</label>
              <textarea class="form-control" id="professional_bio" name="professional_bio"><?php echo htmlspecialchars($ProfessionalBio, ENT_QUOTES, "UTF-8"); ?></textarea>
            </div>

            <div class="form-group">
              <label for="skills">Skills</label>
              <input class="form-control" id="skills" name="skills" type="text" value="<?php echo htmlspecialchars($Skills, ENT_QUOTES, "UTF-8"); ?>" />
            </div>

            <div class="form-group">
              <label for="website">Portfolio/website</label>
              <input class="form-control" id="website" name="website" type="url" value="<?php echo htmlspecialchars($Website, ENT_QUOTES, "UTF-8"); ?>" />
              <span class="error"><?php echo htmlspecialchars($WebsiteError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>

            <div class="form-grid">
              <div class="form-group">
                <label for="current_password">Current password</label>
                <input class="form-control" id="current_password" name="current_password" type="password" />
              </div>
              <div class="form-group">
                <label for="new_password">New password</label>
                <input class="form-control" id="new_password" name="new_password" type="password" />
              </div>
            </div>
            <span class="error"><?php echo htmlspecialchars($PasswordError, ENT_QUOTES, "UTF-8"); ?></span>

            <div class="form-actions">
              <button class="btn btn-primary" type="submit">Save changes</button>
              <a class="btn btn-secondary" href="alumni-profile.php">Cancel</a>
            </div>
          </form>
        </section>
      </main>
    </div>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
