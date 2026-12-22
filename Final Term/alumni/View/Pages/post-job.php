<?php
require_once __DIR__ . "/../../Controller/JobController.php";
$activeTopNav = "";
$activeSidebar = "post-job";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Post a Job</title>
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
          <a href="alumni-dashboard.php">Dashboard</a> / Post a job
        </div>

        <div class="page-header">
          <h1><?php echo $EditJobId > 0 ? "Edit job vacancy" : "Post a job vacancy"; ?></h1>
        </div>

        <?php if ($JobMessage !== ""): ?>
          <div class="alert-box alert-box--error" role="alert">
            <?php echo htmlspecialchars($JobMessage, ENT_QUOTES, "UTF-8"); ?>
          </div>
        <?php endif; ?>

        <section class="panel">
          <form class="form-layout" action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="post_job_submit" value="1" />
            <input type="hidden" name="edit_job_id" value="<?php echo $EditJobId; ?>" />

            <div class="section-header">
              <h2>Company information</h2>
            </div>
            <div class="form-grid">
              <div class="form-group">
                <label for="company_name">Company name</label>
                <input class="form-control" id="company_name" name="company_name" type="text" value="<?php echo htmlspecialchars($CompanyName, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($CompanyNameError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="company_website">Company website</label>
                <input class="form-control" id="company_website" name="company_website" type="url" value="<?php echo htmlspecialchars($CompanyWebsite, ENT_QUOTES, "UTF-8"); ?>" />
              </div>
              <div class="form-group">
                <label for="company_email">Company email</label>
                <input class="form-control" id="company_email" name="company_email" type="email" value="<?php echo htmlspecialchars($CompanyEmail, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($CompanyEmailError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="company_address">Company address</label>
                <input class="form-control" id="company_address" name="company_address" type="text" value="<?php echo htmlspecialchars($CompanyAddress, ENT_QUOTES, "UTF-8"); ?>" />
              </div>
              <div class="form-group">
                <label for="industry">Industry</label>
                <select id="industry" name="industry">
                  <option value="Technology" <?php if ($Industry === "Technology") echo "selected"; ?>>Technology</option>
                  <option value="Finance" <?php if ($Industry === "Finance") echo "selected"; ?>>Finance</option>
                  <option value="Design" <?php if ($Industry === "Design") echo "selected"; ?>>Design</option>
                  <option value="Healthcare" <?php if ($Industry === "Healthcare") echo "selected"; ?>>Healthcare</option>
                </select>
              </div>
              <div class="form-group">
                <label for="company_logo">Company logo</label>
                <input class="form-control" id="company_logo" name="company_logo" type="file" accept="image/*" />
                <span class="error"><?php echo htmlspecialchars($LogoError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
            </div>

            <div class="section-header section-header--spaced">
              <h2>Job information</h2>
            </div>
            <div class="form-grid">
              <div class="form-group">
                <label for="job_title">Job title</label>
                <input class="form-control" id="job_title" name="job_title" type="text" value="<?php echo htmlspecialchars($JobTitle, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($JobTitleError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="job_category">Job category</label>
                <select id="job_category" name="job_category">
                  <option value="Engineering" <?php if ($JobCategory === "Engineering") echo "selected"; ?>>Engineering</option>
                  <option value="Product" <?php if ($JobCategory === "Product") echo "selected"; ?>>Product</option>
                  <option value="Design" <?php if ($JobCategory === "Design") echo "selected"; ?>>Design</option>
                  <option value="Data" <?php if ($JobCategory === "Data") echo "selected"; ?>>Data</option>
                </select>
              </div>
              <div class="form-group">
                <label for="job_type">Job type</label>
                <select id="job_type" name="job_type">
                  <option value="Full-time" <?php if ($JobType === "Full-time") echo "selected"; ?>>Full-time</option>
                  <option value="Part-time" <?php if ($JobType === "Part-time") echo "selected"; ?>>Part-time</option>
                  <option value="Contract" <?php if ($JobType === "Contract") echo "selected"; ?>>Contract</option>
                  <option value="Internship" <?php if ($JobType === "Internship") echo "selected"; ?>>Internship</option>
                </select>
              </div>
              <div class="form-group">
                <label for="work_location">Work location</label>
                <input class="form-control" id="work_location" name="work_location" type="text" value="<?php echo htmlspecialchars($WorkLocation, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($WorkLocationError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="work_mode">Work mode</label>
                <select id="work_mode" name="work_mode">
                  <option value="On-site" <?php if ($WorkMode === "On-site") echo "selected"; ?>>On-site</option>
                  <option value="Remote" <?php if ($WorkMode === "Remote") echo "selected"; ?>>Remote</option>
                  <option value="Hybrid" <?php if ($WorkMode === "Hybrid") echo "selected"; ?>>Hybrid</option>
                </select>
              </div>
              <div class="form-group">
                <label for="vacancies">Number of vacancies</label>
                <input class="form-control" id="vacancies" name="vacancies" type="number" min="1" value="<?php echo htmlspecialchars($Vacancies, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($VacanciesError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
              <div class="form-group">
                <label for="salary_range">Salary range</label>
                <input class="form-control" id="salary_range" name="salary_range" type="text" value="<?php echo htmlspecialchars($SalaryRange, ENT_QUOTES, "UTF-8"); ?>" />
              </div>
              <div class="form-group">
                <label for="experience_level">Experience level</label>
                <select id="experience_level" name="experience_level">
                  <option value="1-3 Years" <?php if ($ExperienceLevel === "1-3 Years") echo "selected"; ?>>1-3 Years</option>
                  <option value="Fresh Graduate" <?php if ($ExperienceLevel === "Fresh Graduate") echo "selected"; ?>>Fresh Graduate</option>
                  <option value="3-5 Years" <?php if ($ExperienceLevel === "3-5 Years") echo "selected"; ?>>3-5 Years</option>
                </select>
              </div>
              <div class="form-group">
                <label for="application_deadline">Application deadline</label>
                <input class="form-control" id="application_deadline" name="application_deadline" type="date" value="<?php echo htmlspecialchars($ApplicationDeadline, ENT_QUOTES, "UTF-8"); ?>" />
                <span class="error"><?php echo htmlspecialchars($DeadlineError, ENT_QUOTES, "UTF-8"); ?></span>
              </div>
            </div>

            <div class="section-header section-header--spaced">
              <h2>Job description</h2>
            </div>
            <div class="form-group">
              <label for="job_description">Job description</label>
              <textarea class="form-control" id="job_description" name="job_description"><?php echo htmlspecialchars($JobDescription, ENT_QUOTES, "UTF-8"); ?></textarea>
              <span class="error"><?php echo htmlspecialchars($JobDescriptionError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
            <div class="form-group">
              <label for="responsibilities">Responsibilities</label>
              <textarea class="form-control" id="responsibilities" name="responsibilities"><?php echo htmlspecialchars($Responsibilities, ENT_QUOTES, "UTF-8"); ?></textarea>
            </div>
            <div class="form-group">
              <label for="educational_requirements">Educational requirements</label>
              <textarea class="form-control" id="educational_requirements" name="educational_requirements"><?php echo htmlspecialchars($EducationalRequirements, ENT_QUOTES, "UTF-8"); ?></textarea>
            </div>
            <div class="form-group">
              <label for="required_skills">Required skills</label>
              <input class="form-control" id="required_skills" name="required_skills" type="text" value="<?php echo htmlspecialchars($RequiredSkills, ENT_QUOTES, "UTF-8"); ?>" />
            </div>
            <div class="form-group">
              <label for="additional_requirements">Additional requirements</label>
              <textarea class="form-control" id="additional_requirements" name="additional_requirements"><?php echo htmlspecialchars($AdditionalRequirements, ENT_QUOTES, "UTF-8"); ?></textarea>
            </div>

            <div class="section-header section-header--spaced">
              <h2>Application information</h2>
            </div>
            <div class="form-grid">
              <div class="form-group">
                <label for="application_email">Application email</label>
                <input class="form-control" id="application_email" name="application_email" type="email" value="<?php echo htmlspecialchars($ApplicationEmail, ENT_QUOTES, "UTF-8"); ?>" />
              </div>
              <div class="form-group">
                <label for="cv_submission_option">CV submission option</label>
                <select id="cv_submission_option" name="cv_submission_option">
                  <option value="Portal upload" <?php if ($CvSubmissionOption === "Portal upload") echo "selected"; ?>>Portal upload</option>
                  <option value="Direct email" <?php if ($CvSubmissionOption === "Direct email") echo "selected"; ?>>Direct email</option>
                  <option value="External portal" <?php if ($CvSubmissionOption === "External portal") echo "selected"; ?>>External portal</option>
                </select>
              </div>
              <div class="form-group form-group--full">
                <label for="external_application_url">External application URL</label>
                <input class="form-control" id="external_application_url" name="external_application_url" type="url" value="<?php echo htmlspecialchars($ExternalApplicationUrl, ENT_QUOTES, "UTF-8"); ?>" />
              </div>
            </div>

            <div class="form-actions">
              <button class="btn btn-primary" type="submit" name="submit_action" value="Approved">Publish job</button>
              <button class="btn btn-secondary btn-blue-border" type="submit" name="submit_action" value="Draft">Save as draft</button>
              <a class="btn btn-danger" href="alumni-dashboard.php">Cancel</a>
            </div>
          </form>
        </section>
      </main>
    </div>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
