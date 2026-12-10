<?php

require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/../Model/session.php";

if (!empty($_SESSION["loged_in"])) {
    header("Location: dashboard.php");
    exit();
}

function validateLoginStudentID(string $StudentID): string
{
    if ($StudentID === "") {
        return "Student ID is required.";
    }

    if (!preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]$/", $StudentID)) {
        return "Enter a valid AIUB Student ID (example: 24-59556-3).";
    }

    return "";
}

function validateLoginPassword(string $Password): string
{
    if ($Password === "") {
        return "Password is required.";
    }

    if (strlen($Password) < 8) {
        return "Password must be at least 8 characters.";
    }

    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[\\W_]).{8,}$/", $Password)) {
        return "Please follow the password rules.";
    }

    return "";
}

$StudentID = "";
$Password = "";
$StudentIDError = "";
$PasswordError = "";
$LoginError = "";
$Remember = false;

if (isset($_COOKIE["remember_user"])) {
    $StudentID = $_COOKIE["remember_user"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $StudentID = trim($_POST["StudentID"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $Remember = isset($_POST["RememberMe"]);

    $StudentIDError = validateLoginStudentID($StudentID);
    $PasswordError = validateLoginPassword($Password);

    if ($StudentIDError === "" && $PasswordError === "") {
        $db = new Database();
        $student = $db->loginStudent($StudentID, $Password);

        if ($student) {
            session_regenerate_id(true);
            $_SESSION["loged_in"] = true;
            $_SESSION["student_id"] = $student["student_id"];
            $_SESSION["full_name"] = $student["full_name"];

            if ($Remember) {
                setcookie("remember_user", $StudentID, time() + 3600, "/");
            } else {
                setcookie("remember_user", "", time() - 3600, "/");
            }

            header("Location: dashboard.php");
            exit();
        } else {
            $LoginError = "Invalid Student ID or password.";
        }
    }
}
