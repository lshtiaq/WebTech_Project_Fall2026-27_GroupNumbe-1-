<?php
$activeTopNav = $activeTopNav ?? "";
$isNotificationsPage = ($activeTopNav === "notifications");
?>
<header class="alumni-header">
  <div class="top-nav-strip">
    <div class="container nav-top-row">
      <div class="brand-mini">AIUB Placement Hub</div>
      <div class="utility-links">
        <a href="find-jobs.php" class="nav-search"><span>🔍</span> Job Search</a>
        <a href="https://www.aiub.edu/" target="_blank" rel="noreferrer">AIUB Website</a>
        <a href="notifications.php"<?php if ($isNotificationsPage) echo ' aria-current="page"'; ?>>Notifications</a>
      </div>
    </div>
  </div>
  <div class="main-nav-strip">
    <div class="container main-nav-row">
      <a class="nav-center-mark" href="alumni-dashboard.php" aria-label="AIUB Placement Hub home">
        <img src="../Assets/aiub-seal-small.jpg" alt="AIUB seal" />
      </a>
      <nav class="main-navigation" aria-label="Primary navigation">
        <a href="alumni-dashboard.php"<?php if ($activeTopNav === "home") echo ' class="active"'; ?>>HOME</a>
        <a href="career-support.php"<?php if ($activeTopNav === "career-support") echo ' class="active"'; ?>>CAREER SUPPORT</a>
        <a href="companies.php"<?php if ($activeTopNav === "companies") echo ' class="active"'; ?>>COMPANIES</a>
        <a href="find-jobs.php"<?php if ($activeTopNav === "jobs") echo ' class="active"'; ?>>JOBS &amp; INTERNSHIPS</a>
      </nav>
    </div>
  </div>
</header>
