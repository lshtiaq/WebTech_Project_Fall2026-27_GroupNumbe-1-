<?php

require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/../Model/session.php";

if (empty($_SESSION["student_id"])) {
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

$ProfileErrors = [];
$ProfileMessage = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $FullName = trim($_POST["FullName"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $Department = trim($_POST["Department"] ?? "");
    $CGPA = trim($_POST["CGPA"] ?? "");
    $GraduationYear = trim($_POST["GraduationYear"] ?? "");
    $Skills = trim($_POST["Skills"] ?? "");
    $LinkedIn = trim($_POST["LinkedIn"] ?? "");
    $Bio = trim($_POST["Bio"] ?? "");

    if (!preg_match("/^[a-zA-Z][a-zA-Z .'-]{2,49}$/", $FullName)) {
        $ProfileErrors["FullName"] = "Enter a valid name (3-50 characters).";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]@student\.aiub\.edu$/i", $Email)) {
        $ProfileErrors["Email"] = "Enter your valid AIUB student email.";
    }
    if (!preg_match("/^(?:\+88|88)?01[3-9][0-9]{8}$/", $Phone)) {
        $ProfileErrors["Phone"] = "Enter a valid Bangladeshi mobile number.";
    }

    $AllowedDepartments = ["CS", "CSE", "EEE", "BBA", "IPE"];
    if (!in_array($Department, $AllowedDepartments, true)) {
        $ProfileErrors["Department"] = "Select a valid department.";
    }
    if ($CGPA !== "" && (!is_numeric($CGPA) || (float)$CGPA < 0 || (float)$CGPA > 4)) {
        $ProfileErrors["CGPA"] = "CGPA must be between 0.00 and 4.00.";
    }
    if ($GraduationYear !== "" &&
        (!preg_match("/^[0-9]{4}$/", $GraduationYear) ||
         (int)$GraduationYear < (int)date("Y") ||
         (int)$GraduationYear > (int)date("Y") + 10)) {
        $ProfileErrors["GraduationYear"] = "Enter a valid graduation year.";
    }
    if (strlen($Skills) > 1000) {
        $ProfileErrors["Skills"] = "Skills must be 1000 characters or fewer.";
    }
    if ($LinkedIn !== "" &&
        (!filter_var($LinkedIn, FILTER_VALIDATE_URL) ||
         !preg_match("/^https:\/\/(www\.)?linkedin\.com\/in\//i", $LinkedIn))) {
        $ProfileErrors["LinkedIn"] = "Enter a valid LinkedIn profile URL.";
    }
    if (strlen($Bio) > 200) {
        $ProfileErrors["Bio"] = "Bio cannot exceed 200 characters.";
    }
    if (!isset($ProfileErrors["Email"]) &&
        $db->emailExistsForOtherStudent($Email, $_SESSION["student_id"])) {
        $ProfileErrors["Email"] = "This email is already used by another account.";
    }

    if (empty($ProfileErrors)) {
        $saved = $db->updateStudentProfile(
            $_SESSION["student_id"], $FullName, $Email, $Phone, $Department,
            $CGPA, $GraduationYear, $Skills, $LinkedIn, $Bio
        );
        if ($saved) {
            $_SESSION["full_name"] = $FullName;
            header("Location: profile.php?updated=1");
            exit();
        }
        $ProfileMessage = "Profile could not be updated. Please try again.";
    }

    $Student["full_name"] = $FullName;
    $Student["email"] = $Email;
    $Student["phone"] = $Phone;
    $Student["department"] = $Department;
    $Student["cgpa"] = $CGPA;
    $Student["graduation_year"] = $GraduationYear;
    $Student["skills"] = $Skills;
    $Student["linkedin"] = $LinkedIn;
    $Student["bio"] = $Bio;
}
