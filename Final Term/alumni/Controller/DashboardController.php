<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/AuthHelper.php";

requireAlumniLogin();

$db = new Database();
$currentAlumniId = (int)$_SESSION["alumni_id"];
$canManageJobs = isAlumniEmployed($db);

$studentConnectionsCount = $db->countStudents();
$activeJobsCount = $db->countActiveJobs();
$applicationsCount = $db->countApplicationsByAlumni($currentAlumniId);
$recentNotifications = $db->getNotificationsByAlumni($currentAlumniId, 4);
$myPostedJobs = $canManageJobs ? array_slice($db->getJobsByAlumni($currentAlumniId), 0, 4) : [];
