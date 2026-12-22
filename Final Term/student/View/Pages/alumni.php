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
                <a href="dashboard.php" >Dashboard</a>
                <a href="profile.php">My Profile</a>
                <a href="editProfile.php">Edit Profile</a>
                <a href="alumni.php" class="active">Alumni List</a>
                <a href="jobs.php" >Job Listings</a>
            </nav>
        </aside>
