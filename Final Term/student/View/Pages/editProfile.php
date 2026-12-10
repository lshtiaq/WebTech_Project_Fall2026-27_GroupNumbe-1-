<?php
require_once __DIR__ . "/../../Controller/profileController.php";
function profileValue($key) {
    global $Student;
    return htmlspecialchars((string)($Student[$key] ?? ""), ENT_QUOTES, "UTF-8");
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/style.css">
    <script src="../../JS/script.js" defer></script>
    <title>Edit Profile</title>
</head>
<body class="editProfileBody">
<header class="header">
    <div class="logo-section">
        <div class="logo"><img src="../../Assets/aiub-logo.png" alt="AIUB Logo"></div>
        <div class="brand-name"><h1>AIUB</h1><p>PLACEMENT HUB</p></div>
    </div>
    <div class="user-section">
        <span>Welcome, <?php echo htmlspecialchars(strtoupper($Student["full_name"]), ENT_QUOTES, "UTF-8"); ?></span>
        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="main-container">
    <aside class="sidebar"><nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">My Profile</a>
        <a href="editProfile.php" class="active">Edit Profile</a>
        <a href="alumni.php">Alumni List</a>
        <a href="jobs.php">Job Listings</a>
    </nav></aside>

    <main class="container">
        <?php if (!empty($ProfileMessage)): ?><p class="validation-error"><?php echo htmlspecialchars($ProfileMessage, ENT_QUOTES, "UTF-8"); ?></p><?php endif; ?>
        <form method="post" action="" novalidate>
            <fieldset><legend>Personal Information</legend><table>
                <tr><td><label for="FullName">Full Name:</label></td><td><input type="text" id="FullName" name="FullName" value="<?php echo profileValue("full_name"); ?>" required><p class="validation-error"><?php echo htmlspecialchars($ProfileErrors["FullName"] ?? "", ENT_QUOTES, "UTF-8"); ?></p></td></tr>
                <tr><td><label for="StudentID">Student ID:</label></td><td><input type="text" id="StudentID" name="StudentID" value="<?php echo profileValue("student_id"); ?>" readonly></td></tr>
                <tr><td><label for="Email">Email:</label></td><td><input type="email" id="Email" name="Email" value="<?php echo profileValue("email"); ?>" required><p class="validation-error"><?php echo htmlspecialchars($ProfileErrors["Email"] ?? "", ENT_QUOTES, "UTF-8"); ?></p></td></tr>
                <tr><td><label for="Phone">Phone:</label></td><td><input type="tel" id="Phone" name="Phone" value="<?php echo profileValue("phone"); ?>" required><p class="validation-error"><?php echo htmlspecialchars($ProfileErrors["Phone"] ?? "", ENT_QUOTES, "UTF-8"); ?></p></td></tr>
            </table></fieldset>

            <fieldset><legend>Academic Information</legend><table>
                <tr><td><label for="Department">Department:</label></td><td><select id="Department" name="Department" required>
                    <option value="" <?php echo empty($Student["department"]) ? "selected" : ""; ?>>Select department</option>
                    <?php foreach (["CS", "CSE", "EEE", "BBA", "IPE"] as $department): ?>
                        <option value="<?php echo $department; ?>" <?php echo (($Student["department"] ?? "") === $department) ? "selected" : ""; ?>><?php echo $department; ?></option>
                    <?php endforeach; ?>
                </select><p class="validation-error"><?php echo htmlspecialchars($ProfileErrors["Department"] ?? "", ENT_QUOTES, "UTF-8"); ?></p></td></tr>
                <tr><td><label for="CGPA">CGPA:</label></td><td><input type="number" id="CGPA" name="CGPA" value="<?php echo profileValue("cgpa"); ?>" step="0.01" min="0" max="4"><p class="validation-error"><?php echo htmlspecialchars($ProfileErrors["CGPA"] ?? "", ENT_QUOTES, "UTF-8"); ?></p></td></tr>
                <tr><td><label for="GraduationYear">Graduation Year:</label></td><td><input type="number" id="GraduationYear" name="GraduationYear" value="<?php echo profileValue("graduation_year"); ?>"><p class="validation-error"><?php echo htmlspecialchars($ProfileErrors["GraduationYear"] ?? "", ENT_QUOTES, "UTF-8"); ?></p></td></tr>
            </table></fieldset>

            <fieldset><legend>Career Profile</legend><table>
                <tr><td><label for="Skills">Skills:</label></td><td><input type="text" id="Skills" name="Skills" value="<?php echo profileValue("skills"); ?>"><p class="validation-error"><?php echo htmlspecialchars($ProfileErrors["Skills"] ?? "", ENT_QUOTES, "UTF-8"); ?></p></td></tr>
                <tr><td><label for="LinkedIn">LinkedIn:</label></td><td><input type="url" id="LinkedIn" name="LinkedIn" value="<?php echo profileValue("linkedin"); ?>" placeholder="https://linkedin.com/in/yourname"><p class="validation-error"><?php echo htmlspecialchars($ProfileErrors["LinkedIn"] ?? "", ENT_QUOTES, "UTF-8"); ?></p></td></tr>
                <tr><td><label for="Bio">Short Bio:</label></td><td><textarea id="Bio" name="Bio" maxlength="200"><?php echo profileValue("bio"); ?></textarea><p class="counter" id="BioCounter">0/200</p><p class="validation-error"><?php echo htmlspecialchars($ProfileErrors["Bio"] ?? "", ENT_QUOTES, "UTF-8"); ?></p></td></tr>
            </table></fieldset>
            <div class="buttons"><input type="submit" id="submit" value="Save changes"><button type="button" id="reset" onclick="window.location.href='profile.php'">Cancel</button></div>
        </form>
    </main>
</div>
</body>
</html>
