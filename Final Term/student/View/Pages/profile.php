<!doctype html>
<html lang="en-us">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale = 1.0" />
    <title>AIUB PLACEMENT HUB</title>
    <link rel="stylesheet" href="../Design/style.css" />
    <script src="../../JS/script.js" defer></script>
  </head>

  <body>
    <header class="header">
      <div class="logo-section">
        <div class="logo">
          <img src="../../Assets/aiub-logo.png" alt="AIUB Logo" />
        </div>

        <div class="brand-name">
          <h1>AIUB</h1>
          <p>PLACEMENT HUB</p>
        </div>
      </div>
      <div class="user-section">
        <span id="userNameHeader">Welcome, ISHTIAQ AHMED</span>
        <a href="../../index.html">Logout</a>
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
          <div class="profile-picture" id="profileInitials">IA</div>

          <div class="profile-details">
            <h1 id="profileName">Ishtiaq Ahmed</h1>
            <p id="profileStudentID">24-59556-3</p>
          </div>
        </section>

        <section class="student-information">
          <div class="profile-heading">Student Information</div>

          <div class="information-table">
            <div class="info-row">
              <div class="info-label">Email</div>
              <div class="info-value" id="profileEmail">24-59556-3@student.aiub.edu</div>
            </div>

            <div class="info-row">
              <div class="info-label">Phone</div>
              <div class="info-value" id="profilePhone">01766230046</div>
            </div>

            <div class="info-row">
              <div class="info-label">Department</div>
              <div class="info-value" id="profileDepartment">CS</div>
            </div>

            <div class="info-row">
              <div class="info-label">CGPA</div>
              <div class="info-value" id="profileCGPA">3.75</div>
            </div>

            <div class="info-row">
              <div class="info-label">Graduation Year</div>
              <div class="info-value" id="profileGraduationYear">2027</div>
            </div>

            <div class="info-row">
              <div class="info-label">Skills</div>
              <div class="info-value" id="profileSkills">Html</div>
            </div>

            <div class="info-row">
              <div class="info-label">LinkedIn</div>
              <div class="info-value not-added" id="profileLinkedIn">Not added yet</div>
            </div>

            <div class="info-row">
              <div class="info-label">Bio</div>
              <div class="info-value not-added" id="profileBio">Not added yet</div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </body>
</html>