<?php
require_once __DIR__ . "/../../Controller/authController.php";
function profileDisplay($key) {
    global $Student;
    $value = $Student[$key] ?? "";
    return htmlspecialchars((string)($value === null ? "" : $value), ENT_QUOTES, "UTF-8");
}
$fullName = $Student["full_name"];
$nameParts = preg_split("/\s+/", trim($fullName));
$initials = "";
foreach ($nameParts as $part) {
    if ($part !== "") $initials .= strtoupper(substr($part, 0, 1));
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AIUB PLACEMENT HUB - Profile</title>
    <link rel="stylesheet" href="../Design/style.css">
</head>
<body>
<header class="header">
    <div class="logo-section"><div class="logo"><img src="../../Assets/aiub-logo.png" alt="AIUB Logo"></div><div class="brand-name"><h1>AIUB</h1><p>PLACEMENT HUB</p></div></div>
    <div class="user-section"><span>Welcome, <?php echo htmlspecialchars(strtoupper($fullName), ENT_QUOTES, "UTF-8"); ?></span><a href="logout.php">Logout</a></div>
</header>
<div class="main-container">
    <aside class="sidebar"><nav>
        <a href="dashboard.php">Dashboard</a><a href="profile.php" class="active">My Profile</a><a href="editProfile.php">Edit Profile</a><a href="alumni.php">Alumni List</a><a href="jobs.php">Job Listings</a>
    </nav></aside>
    <main class="profile-container">
        <?php if (isset($_GET["updated"])): ?><p class="auth-message">Profile updated successfully.</p><?php endif; ?>
        <section class="profile-header"><div class="profile-picture"><?php echo htmlspecialchars($initials, ENT_QUOTES, "UTF-8"); ?></div><div class="profile-details"><h1><?php echo htmlspecialchars($fullName, ENT_QUOTES, "UTF-8"); ?></h1><p><?php echo profileDisplay("student_id"); ?></p></div></section>
        <section class="student-information">
            <div class="profile-heading">Student Information</div>
            <div class="information-table">
                <div class="info-row"><div class="info-label">Email</div><div class="info-value"><?php echo profileDisplay("email"); ?></div></div>
                <div class="info-row"><div class="info-label">Phone</div><div class="info-value"><?php echo profileDisplay("phone"); ?></div></div>
                <div class="info-row"><div class="info-label">Department</div><div class="info-value"><?php echo profileDisplay("department") ?: "Not added yet"; ?></div></div>
                <div class="info-row"><div class="info-label">CGPA</div><div class="info-value"><?php echo profileDisplay("cgpa") ?: "Not added yet"; ?></div></div>
                <div class="info-row"><div class="info-label">Graduation Year</div><div class="info-value"><?php echo profileDisplay("graduation_year") ?: "Not added yet"; ?></div></div>
                <div class="info-row"><div class="info-label">Skills</div><div class="info-value"><?php echo profileDisplay("skills") ?: "Not added yet"; ?></div></div>
                <div class="info-row"><div class="info-label">LinkedIn</div><div class="info-value"><?php echo profileDisplay("linkedin") ?: "Not added yet"; ?></div></div>
                <div class="info-row"><div class="info-label">Bio</div><div class="info-value"><?php echo profileDisplay("bio") ?: "Not added yet"; ?></div></div>
            </div>
        </section>
    </main>
</div>
</body>
</html>
