<?php
$activeSidebar = $activeSidebar ?? "";
$sidebarName = $_SESSION["full_name"] ?? "Alumni Member";
$sidebarTitle = ($_SESSION["job_title"] ?? "") !== "" ? $_SESSION["job_title"] : "Alumni Member";
$sidebarPhoto = $_SESSION["profile_image"] ?? "";
$sidebarInitials = function_exists("getNameInitials") ? getNameInitials($sidebarName) : "AL";
?>
<aside class="alumni-sidebar">
  <div class="sidebar-profile">
    <?php if ($sidebarPhoto !== ""): ?>
      <img src="../../<?php echo htmlspecialchars($sidebarPhoto, ENT_QUOTES, "UTF-8"); ?>" alt="Profile" />
    <?php else: ?>
      <span class="avatar-placeholder" role="img" aria-label="Profile"><?php echo htmlspecialchars($sidebarInitials, ENT_QUOTES, "UTF-8"); ?></span>
    <?php endif; ?>
    <div>
      <h3><?php echo htmlspecialchars($sidebarName, ENT_QUOTES, "UTF-8"); ?></h3>
      <small><?php echo htmlspecialchars($sidebarTitle, ENT_QUOTES, "UTF-8"); ?></small>
    </div>
  </div>
  <nav class="sidebar-nav" aria-label="Sidebar navigation">
    <a<?php if ($activeSidebar === "dashboard") echo ' class="active"'; ?> href="alumni-dashboard.php">Dashboard</a>
    <a<?php if ($activeSidebar === "profile") echo ' class="active"'; ?> href="alumni-profile.php">My Profile</a>
    <a<?php if ($activeSidebar === "edit-profile") echo ' class="active"'; ?> href="edit-profile.php">Edit Profile</a>
    <a<?php if ($activeSidebar === "student-list") echo ' class="active"'; ?> href="student-list.php">Student Directory</a>
    <a<?php if ($activeSidebar === "alumni-directory") echo ' class="active"'; ?> href="alumni-directory.php">Alumni Directory</a>
    <a<?php if ($activeSidebar === "find-jobs") echo ' class="active"'; ?> href="find-jobs.php">Find Jobs</a>
    <a<?php if ($activeSidebar === "my-applications") echo ' class="active"'; ?> href="my-applications.php">My Applications</a>
    <?php if (function_exists("isAlumniEmployed") && isAlumniEmployed(isset($db) ? $db : null)): ?>
      <a<?php if ($activeSidebar === "post-job") echo ' class="active"'; ?> href="post-job.php">Post a Job</a>
      <a<?php if ($activeSidebar === "manage-jobs") echo ' class="active"'; ?> href="manage-jobs.php">Manage Job Posts</a>
    <?php endif; ?>
    <a href="logout.php">Logout</a>
  </nav>
</aside>
