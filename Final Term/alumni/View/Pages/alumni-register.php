<?php
require_once __DIR__ . "/../../Controller/RegistrationController.php";
$activeTopNav = "";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Placement Hub | Alumni Registration</title>
    <link rel="stylesheet" href="../Design/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="icon" href="../Assets/aiub-favicon.png" type="image/png" />
    <script src="../JS/script.js" defer></script>
  </head>
  <body class="auth-page">
    <?php require __DIR__ . "/../Includes/header.php"; ?>

    <main class="auth-main">
      <div class="auth-panel">
        <div class="auth-intro">
          <h1>Register as an alumnus</h1>
          <p>Create your alumni account to connect with students, manage jobs, and grow your network.</p>
        </div>

        <?php if ($Message !== ""): ?>
          <div class="alert-box alert-box--error" role="alert">
            <?php echo htmlspecialchars($Message, ENT_QUOTES, "UTF-8"); ?>
          </div>
        <?php endif; ?>

        <form class="auth-form" id="registrationForm" action="" method="post" onsubmit="return collect_data()" novalidate>
          <div class="form-grid">
            <div class="form-group">
              <label for="full_name">Full name</label>
              <input class="form-control" id="full_name" name="full_name" type="text" value="<?php echo htmlspecialchars($FullName, ENT_QUOTES, "UTF-8"); ?>" required />
              <span class="error" id="FullNameError" role="alert"><?php echo htmlspecialchars($FullNameError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
            <div class="form-group">
              <label for="email">Email address</label>
              <input class="form-control" id="email" name="email" type="email" value="<?php echo htmlspecialchars($Email, ENT_QUOTES, "UTF-8"); ?>" oninput="CheckEmail()" required />
              <span class="error" id="EmailError" role="alert"><?php echo htmlspecialchars($EmailError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
            <div class="form-group">
              <label for="phone">Phone number</label>
              <input class="form-control" id="phone" name="phone" type="tel" value="<?php echo htmlspecialchars($Phone, ENT_QUOTES, "UTF-8"); ?>" required />
              <span class="error" id="PhoneError" role="alert"><?php echo htmlspecialchars($PhoneError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
            <div class="form-group">
              <label for="birth_date">Date of birth</label>
              <input class="form-control" id="birth_date" name="birth_date" type="date" value="<?php echo htmlspecialchars($BirthDate, ENT_QUOTES, "UTF-8"); ?>" required />
              <span class="error" id="BirthDateError" role="alert"><?php echo htmlspecialchars($BirthDateError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
            <div class="form-group">
              <label for="alumni_id">Alumni ID</label>
              <input class="form-control" id="alumni_id" name="alumni_id" type="text" placeholder="19-XXXXX-1" value="<?php echo htmlspecialchars($AlumniID, ENT_QUOTES, "UTF-8"); ?>" oninput="CheckAlumniId()" required />
              <span class="error" id="AlumniIDError" role="alert"><?php echo htmlspecialchars($AlumniIDError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
            <div class="form-group">
              <label for="department">Department</label>
              <select id="department" name="department" required>
                <option value="">Select department</option>
                <option value="CSE" <?php if ($Department === "CSE") echo "selected"; ?>>CSE</option>
                <option value="EEE" <?php if ($Department === "EEE") echo "selected"; ?>>EEE</option>
                <option value="BBA" <?php if ($Department === "BBA") echo "selected"; ?>>BBA</option>
                <option value="Architecture" <?php if ($Department === "Architecture") echo "selected"; ?>>Architecture</option>
                <option value="English" <?php if ($Department === "English") echo "selected"; ?>>English</option>
              </select>
              <span class="error" id="DepartmentError" role="alert"><?php echo htmlspecialchars($DepartmentError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
            <div class="form-group">
              <label for="degree">Degree</label>
              <select id="degree" name="degree" required>
                <option value="">Select degree</option>
                <option value="BSc in Computer Science" <?php if ($Degree === "BSc in Computer Science") echo "selected"; ?>>BSc in Computer Science</option>
                <option value="BSc in EEE" <?php if ($Degree === "BSc in EEE") echo "selected"; ?>>BSc in EEE</option>
                <option value="BBA" <?php if ($Degree === "BBA") echo "selected"; ?>>BBA</option>
                <option value="BA in English" <?php if ($Degree === "BA in English") echo "selected"; ?>>BA in English</option>
              </select>
              <span class="error" id="DegreeError" role="alert"><?php echo htmlspecialchars($DegreeError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
            <div class="form-group">
              <label for="graduation_year">Graduation year</label>
              <input class="form-control" id="graduation_year" name="graduation_year" type="number" min="2000" max="2035" value="<?php echo htmlspecialchars($GraduationYear, ENT_QUOTES, "UTF-8"); ?>" required />
              <span class="error" id="GraduationYearError" role="alert"><?php echo htmlspecialchars($GraduationYearError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
            <div class="form-group">
              <label for="employment_status">Employment status</label>
              <select id="employment_status" name="employment_status" required>
                <option value="">Select status</option>
                <option value="Employed" <?php if ($EmploymentStatus === "Employed") echo "selected"; ?>>Employed</option>
                <option value="Self-employed" <?php if ($EmploymentStatus === "Self-employed") echo "selected"; ?>>Self-employed</option>
                <option value="Seeking opportunities" <?php if ($EmploymentStatus === "Seeking opportunities") echo "selected"; ?>>Seeking opportunities</option>
                <option value="Student" <?php if ($EmploymentStatus === "Student") echo "selected"; ?>>Student</option>
              </select>
              <span class="error" id="EmploymentStatusError" role="alert"><?php echo htmlspecialchars($EmploymentStatusError, ENT_QUOTES, "UTF-8"); ?></span>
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
              <label for="linkedin_url">LinkedIn URL</label>
              <input class="form-control" id="linkedin_url" name="linkedin_url" type="url" value="<?php echo htmlspecialchars($LinkedInURL, ENT_QUOTES, "UTF-8"); ?>" />
              <span class="error" id="LinkedInURLError" role="alert"><?php echo htmlspecialchars($LinkedInURLError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
            <div class="form-group">
              <label for="password">Password</label>
              <input class="form-control" id="password" name="password" type="password" required />
              <span class="error" id="PasswordError" role="alert"><?php echo htmlspecialchars($PasswordError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
            <div class="form-group">
              <label for="confirm_password">Confirm password</label>
              <input class="form-control" id="confirm_password" name="confirm_password" type="password" required />
              <span class="error" id="ConfirmPasswordError" role="alert"><?php echo htmlspecialchars($ConfirmPasswordError, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
          </div>

          <label class="inline-checkbox" for="terms">
            <input type="checkbox" id="terms" name="terms" <?php if ($Terms) echo "checked"; ?> required />
            <span>I agree to all the terms and conditions.</span>
          </label>
          <span class="error" id="TermsError" role="alert"><?php echo htmlspecialchars($TermsError, ENT_QUOTES, "UTF-8"); ?></span>

          <button class="btn btn-primary" type="submit">Register</button>
        </form>

        <div class="link-row link-row--space-24">
          <span>Already have an account?</span>
          <a class="small-link" href="alumni-login.php">Sign in</a>
        </div>

        <div class="link-row link-row--space-24">
          <span>Are you a student?</span>
          <a class="small-link" href="../../../student/View/Pages/register.php">Student Registration</a>
        </div>

        <div class="link-row link-row--space-24">
          <a class="small-link" href="../../../index.html">← Back to role selection</a>
        </div>
      </div>
    </main>

    <?php require __DIR__ . "/../Includes/footer.php"; ?>
  </body>
</html>
