<?php
require_once __DIR__ . "/../../Controller/editProfileController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/style.css">
    <script src="../JS/script.js" defer></script>
    <title>Edit Profile</title>
</head>

<body class="editProfileBody">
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
          <a href="profile.php">My Profile</a>
          <a href="editProfile.php" class="active">Edit Profile</a>
          <a href="alumni.php">Alumni List</a>
          <a href="jobs.php">Job Listings</a>
        </nav>
      </aside>

      <div class="container">

        <form method="post" action="" onsubmit="return collect_data()" novalidate>
            <fieldset>
                <legend>Personal Information</legend>

                <table>
                    <tr>
                        <td><label for="FullName">Full Name:</label></td>
                        <td>
                            <input type="text" id="FullName" name="FullName" value="<?php echo htmlspecialchars($FullName); ?>">
                            <span class="error" id="NameError"><?php echo $NameError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="StudentID">Student ID:</label></td>
                        <td>
                            <input type="text" id="StudentID" name="StudentID" value="<?php echo htmlspecialchars($StudentID); ?>" readonly>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="Email">Email:</label></td>
                        <td>
                            <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email); ?>">
                            <span class="error" id="EmailError"><?php echo $EmailError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="Phone">Phone:</label></td>
                        <td>
                            <input type="tel" id="Phone" name="Phone" value="<?php echo htmlspecialchars($Phone); ?>">
                            <span class="error" id="PhoneError"><?php echo $PhoneError; ?></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Academic Information</legend>

                <table>
                    <tr>
                        <td><label for="Department">Department:</label></td>
                        <td>
                            <select id="Department" name="Department">
                                <option value="CS" <?php if($Department == "CS") echo "selected"; ?>>CS</option>
                                <option value="CSE" <?php if($Department == "CSE") echo "selected"; ?>>CSE</option>
                                <option value="EEE" <?php if($Department == "EEE") echo "selected"; ?>>EEE</option>
                                <option value="BBA" <?php if($Department == "BBA") echo "selected"; ?>>BBA</option>
                                <option value="IPE" <?php if($Department == "IPE") echo "selected"; ?>>IPE</option>
                            </select>
                            <span class="error" id="DepartmentError"><?php echo $DepartmentError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="CGPA">CGPA:</label></td>
                        <td>
                            <input type="number" id="CGPA" name="CGPA" value="<?php echo htmlspecialchars($CGPA); ?>" step="0.01" min="0" max="4">
                            <span class="error" id="CGPAError"><?php echo $CGPAError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="GraduationYear">Graduation Year:</label></td>
                        <td>
                            <input type="number" id="GraduationYear" name="GraduationYear" value="<?php echo htmlspecialchars($GraduationYear); ?>">
                            <span class="error" id="YearError"><?php echo $YearError; ?></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Career Profile</legend>

                <table>
                    <tr>
                        <td><label for="Skills">Skills:</label></td>
                        <td>
                            <input type="text" id="Skills" name="Skills" value="<?php echo htmlspecialchars($Skills); ?>">
                            <span class="error" id="SkillsError"><?php echo $SkillsError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="LinkedIn">LinkedIn:</label></td>
                        <td>
                            <input type="url" id="LinkedIn" name="LinkedIn" placeholder="https://linkedin.com/in/yourname" value="<?php echo htmlspecialchars($LinkedIn); ?>">
                            <span class="error" id="LinkedInError"><?php echo $LinkedInError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="Bio">Short Bio:</label></td>
                        <td>
                            <textarea id="Bio" name="Bio" maxlength="200" placeholder="Tell recruiters about yourself"><?php echo htmlspecialchars($Bio); ?></textarea>
                            <p class="counter" id="BioCounter">0/200</p>
                            <span class="error" id="BioError"><?php echo $BioError; ?></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <span class="error"><?php echo $Message; ?></span>

            <div class="buttons">
                <input type="submit" id="submit" value="Save changes">
                <button type="button" id="reset" onclick="cancelEdit()">Cancel</button>
            </div>
        </form>
      </div>
    </div>
</body>
</html>
