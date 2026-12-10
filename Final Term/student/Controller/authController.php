<?php

require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/../Model/session.php";

if (empty($_SESSION["loged_in"]) || empty($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

$db = new Database();
$Student = $db->getStudentById($_SESSION["student_id"]);

if (!$Student) {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit();
}

$_SESSION["full_name"] = $Student["full_name"];
