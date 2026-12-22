<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/AuthHelper.php";

requireAlumniLogin();

$db = new Database();
$currentAlumniId = (int)$_SESSION["alumni_id"];
$notifications = $db->getNotificationsByAlumni($currentAlumniId, 30);
$companies = $db->getCompanies();
