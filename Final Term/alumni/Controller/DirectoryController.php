<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/AuthHelper.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (isset($_POST["ajax_alumni_filter"])) {
    header("Content-Type: application/json; charset=UTF-8");
    if (empty($_SESSION["loged_in"]) || empty($_SESSION["alumni_id"])) {
        http_response_code(401);
        echo json_encode(["error" => "Unauthorized"]);
        exit();
    }

    $search = trim($_POST["search"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $graduationYear = trim($_POST["graduation_year"] ?? "");
    $industry = trim($_POST["industry"] ?? "");

    $db = new Database();
    $rows = $db->getAlumniList($search, $department, $graduationYear, $industry);
    foreach ($rows as &$row) {
        $row["initials"] = getNameInitials($row["full_name"] ?? "");
    }
    echo json_encode(["items" => $rows]);
    exit();
}


if (isset($_POST["ajax_student_filter"])) {
    header("Content-Type: application/json; charset=UTF-8");
    if (empty($_SESSION["loged_in"]) || empty($_SESSION["alumni_id"])) {
        http_response_code(401);
        echo json_encode(["error" => "Unauthorized"]);
        exit();
    }

    $search = trim($_POST["search"] ?? "");
    $name = trim($_POST["student_name"] ?? "");
    $studentId = trim($_POST["student_id"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $skill = trim($_POST["skills"] ?? "");

    $db = new Database();
    $rows = $db->getStudentList($search, $name, $studentId, $department, $skill);
    foreach ($rows as &$row) {
        $row["initials"] = getNameInitials($row["name"] ?? "");
    }
    unset($row);
    echo json_encode(["items" => $rows]);
    exit();
}

requireAlumniLogin();
$db = new Database();


$alumniSearch = trim($_GET["search"] ?? "");
$alumniDept = trim($_GET["department"] ?? "");
$alumniYear = trim($_GET["graduation_year"] ?? "");
$alumniIndustry = trim($_GET["industry"] ?? "");
$alumniList = $db->getAlumniList($alumniSearch, $alumniDept, $alumniYear, $alumniIndustry);


$studentSearch = trim($_GET["search"] ?? ($_GET["student_search"] ?? ""));
$studentName = trim($_GET["student_name"] ?? "");
$studentIdFilter = trim($_GET["student_id"] ?? "");
$studentDept = trim($_GET["department"] ?? ($_GET["student_department"] ?? ""));
$studentSkill = trim($_GET["skills"] ?? "");
$studentList = $db->getStudentList($studentSearch, $studentName, $studentIdFilter, $studentDept, $studentSkill);


$selectedStudent = null;
if (isset($_GET["id"])) {
    $selectedStudent = $db->getStudentById((int)$_GET["id"]);
}
if (!$selectedStudent) {
    $selectedStudent = $db->getFirstStudent();
}
