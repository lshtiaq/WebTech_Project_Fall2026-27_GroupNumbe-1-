<?php
require_once __DIR__ . "/../../Controller/alumniController.php";
?>
<?php
if (!$IsAjaxSearch) {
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
                    <a href="profile.php">My Profile</a>
                    <a href="editProfile.php">Edit Profile</a>
                    <a href="alumni.php" class="active">Alumni List</a>
                    <a href="jobs.php">Job Listings</a>
                </nav>
            </aside>

            <main class="dashboard">
                <div class="alumni-search">
                    <input type="text" id="alumniSearch" name="search" placeholder="Search alumni by name..."
                        aria-label="Search alumni by name" oninput="searchAlumni()" />
                </div>

                <div class="alumni-list" id="alumniList">
                    <?php
}
?>
                <?php
                if (count($AlumniList) > 0) {
                    foreach ($AlumniList as $Alumni) {
                        ?>
                        <div class="alumni-card">
                            <div class="alumni-card-top">
                                <div class="alumni-avatar">
                                    <img src="../Assets/user-icon.png" alt="User Icon" />
                                </div>
                                <div class="alumni-identity">
                                    <h3><?php echo htmlspecialchars($Alumni["Name"]); ?></h3>
                                    <p class="alumni-role"><?php echo htmlspecialchars($Alumni["Headline"]); ?></p>
                                </div>
                            </div>

                            <p class="alumni-meta">
                                <?php echo htmlspecialchars($Alumni["Meta"]); ?>
                            </p>

                            <?php
                            if ($Alumni["Location"] != "") {
                                ?>
                                <p class="alumni-location">
                                    <?php echo htmlspecialchars($Alumni["Location"]); ?>
                                </p>
                                <?php
                            }
                            ?>

                            <?php
                            if (count($Alumni["Skills"]) > 0) {
                                ?>
                                <div class="alumni-skills">
                                    <?php
                                    foreach ($Alumni["Skills"] as $Skill) {
                                        ?>
                                        <span class="alumni-skill"><?php echo htmlspecialchars($Skill); ?></span>
                                        <?php
                                    }
                                    ?>
                                </div>
                                <?php
                            }
                            ?>

                            <?php
                            if ($Alumni["Bio"] != "") {
                                ?>
                                <p class="alumni-bio">
                                    <?php echo htmlspecialchars($Alumni["Bio"]); ?>
                                </p>
                                <?php
                            }
                            ?>

                            <?php
                            if ($Alumni["LinkedInValid"]) {
                                ?>
                                <div class="alumni-actions">
                                    <a class="linkedin-button"
                                        href="<?php echo htmlspecialchars($Alumni["LinkedIn"], ENT_QUOTES, 'UTF-8'); ?>"
                                        target="_blank" rel="noopener noreferrer">LinkedIn</a>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <p class="empty-message">
                        <?php echo $IsAjaxSearch ? "No alumni found matching your search." : "No alumni found yet."; ?></p>
                    <?php
                }
                ?>
                <?php
                if (!$IsAjaxSearch) {
                    ?>
                </div>
            </main>
        </div>
    </body>

    </html>
    <?php
                }
                ?>