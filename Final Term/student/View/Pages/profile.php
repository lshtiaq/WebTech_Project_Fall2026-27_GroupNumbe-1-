<?php
session_start();

if(empty($_SESSION["loged_in"]))
    {
        header("Location: login.php");
        exit();
    }

require_once __DIR__ . "/../../Model/db.php";

$db = new Database();
$student = $db->getStudentById($_SESSION["ID"] ?? "");

if(!$student)
    {
        header("Location: logout.php");
        exit();
    }

$FullName = $student["name"] ?? "";
$StudentID = $student["student_id"] ?? "";
$Email = $student["email"] ?? "";
$Phone = $student["phone"] ?? "";
$Department = $student["department"] ?? "";
$CGPA = $student["cgpa"] ?? "";
$GraduationYear = $student["graduation_yr"] ?? "";
$Skills = $student["skills"] ?? "";
$LinkedIn = $student["linkedin"] ?? "";
$Bio = $student["bio"] ?? "";
?>
<!doctype html>
<html lang="en-us">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale = 1.0" />
    <title>AIUB PLACEMENT HUB</title>
    <link rel="stylesheet" href="../Design/style.css" />
    <script src="../JS/script.js" defer></script>
  </head>

  <body>
    <header class="header">
      <div class="logo-section">
        <div class="logo">
          <img src="../Assets/aiub-logo.png" alt="AIUB Logo" />
        </div>

        <div class="brand-name">
          <h1>AIUB</h1>
          <p>PLACEMENT HUB</p>
        </div>
      </div>
      <div class="user-section">
        <span id="userNameHeader">Welcome, <?php echo htmlspecialchars(strtoupper($FullName)); ?></span>
        <a href="logout.php">Logout</a>
      </div>
    </header>

    <div class="main-container">
      <aside class="sidebar">
        <nav>
          <a href="dashboard.php">Dashboard</a>
          <a href="profile.php" class="active">My Profile</a>
          <a href="editProfile.php">Edit Profile</a>
                <a href="alumni.php">Alumni List</a>
                <a href="jobs.php">Job Listings</a>
        </nav>
      </aside>

      <div class="profile-container">
        <section class="profile-header">
          <div class="profile-picture">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="white" d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path>
            </svg>
          </div>

          <div class="profile-details">
            <h1 id="profileName"><?php echo htmlspecialchars($FullName); ?></h1>
            <p id="profileStudentID"><?php echo htmlspecialchars($StudentID); ?></p>
          </div>
        </section>

        <section class="student-information">
          <div class="profile-heading">Student Information</div>

          <div class="information-table">
            <div class="info-row">
              <div class="info-label">Email</div>
              <div class="info-value" id="profileEmail"><?php echo htmlspecialchars($Email); ?></div>
            </div>

            <div class="info-row">
              <div class="info-label">Phone</div>
              <div class="info-value" id="profilePhone"><?php echo htmlspecialchars($Phone); ?></div>
            </div>

            <div class="info-row">
              <div class="info-label">Department</div>
              <div class="info-value" id="profileDepartment"><?php echo htmlspecialchars($Department != "" ? $Department : "Not added yet"); ?></div>
            </div>

            <div class="info-row">
              <div class="info-label">CGPA</div>
              <div class="info-value" id="profileCGPA"><?php echo htmlspecialchars($CGPA != "" ? $CGPA : "Not added yet"); ?></div>
            </div>

            <div class="info-row">
              <div class="info-label">Graduation Year</div>
              <div class="info-value" id="profileGraduationYear"><?php echo htmlspecialchars($GraduationYear != "" ? $GraduationYear : "Not added yet"); ?></div>
            </div>

            <div class="info-row">
              <div class="info-label">Skills</div>
              <div class="info-value" id="profileSkills"><?php echo htmlspecialchars($Skills != "" ? $Skills : "Not added yet"); ?></div>
            </div>

            <div class="info-row">
              <div class="info-label">LinkedIn</div>
              <div class="info-value <?php if($LinkedIn == "") echo "not-added"; ?>" id="profileLinkedIn"><?php echo htmlspecialchars($LinkedIn != "" ? $LinkedIn : "Not added yet"); ?></div>
            </div>

            <div class="info-row">
              <div class="info-label">Bio</div>
              <div class="info-value <?php if($Bio == "") echo "not-added"; ?>" id="profileBio"><?php echo htmlspecialchars($Bio != "" ? $Bio : "Not added yet"); ?></div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </body>
</html>
