<?php

require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/../Model/session.php";

if (!empty($_SESSION["student_id"])) {
    header("Location: dashboard.php");
    exit();
}

function validateRegistrationName($name)
{
    if ($name === "") return "Full name is required.";
    if (!preg_match("/^[a-zA-Z][a-zA-Z .'-]{2,49}$/", $name)) {
        return "Name must be 3-50 characters and contain valid letters.";
    }
    return "";
}

function validateRegistrationStudentId($studentId)
{
    if ($studentId === "") return "Student ID is required.";
    if (!preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]$/", $studentId)) {
        return "Enter a valid AIUB Student ID (example: 24-59556-3).";
    }
    return "";
}

function validateRegistrationEmail($email, $studentId)
{
    if ($email === "") return "Email is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]@student\.aiub\.edu$/i", $email) ||
        strtolower($email) !== strtolower($studentId . "@student.aiub.edu")) {
        return "Use your Student ID followed by @student.aiub.edu.";
    }
    return "";
}

function validateRegistrationPhone($phone)
{
    if ($phone === "") return "Phone number is required.";
    if (!preg_match("/^(?:\+88|88)?01[3-9][0-9]{8}$/", $phone)) {
        return "Enter a valid Bangladeshi mobile number.";
    }
    return "";
}

function validateRegistrationPassword($password)
{
    if ($password === "") return "Password is required.";
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $password)) {
        return "Use at least 8 characters with uppercase, lowercase, number and special character.";
    }
    return "";
}

$Name = $ID = $Email = $Phone = "";
$Errors = [
    "FullName" => "",
    "StudentID" => "",
    "Email" => "",
    "Phone" => "",
    "Password" => "",
    "ConfirmPassword" => ""
];
$RegistrationError = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $Name = trim($_POST["FullName"] ?? "");
    $ID = trim($_POST["StudentID"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

    $Errors["FullName"] = validateRegistrationName($Name);
    $Errors["StudentID"] = validateRegistrationStudentId($ID);
    $Errors["Email"] = validateRegistrationEmail($Email, $ID);
    $Errors["Phone"] = validateRegistrationPhone($Phone);
    $Errors["Password"] = validateRegistrationPassword($Password);

    if ($ConfirmPassword === "") {
        $Errors["ConfirmPassword"] = "Please confirm your password.";
    } elseif ($Password !== $ConfirmPassword) {
        $Errors["ConfirmPassword"] = "Passwords do not match.";
    }

    if (in_array("", $Errors, true) && count(array_filter($Errors)) === 0) {
        try {
            $db = new Database();

            if ($db->studentExists($ID, $Email)) {
                $RegistrationError = "This Student ID or email is already registered.";
            } else {
                $hashedPassword = password_hash($Password, PASSWORD_DEFAULT);
                if ($db->createStudent($ID, $Name, $Email, $Phone, $hashedPassword)) {
                    header("Location: login.php?registered=1");
                    exit();
                }
                $RegistrationError = "Registration could not be completed. Please try again.";
            }
        } catch (Throwable $error) {
            $RegistrationError = "A database error occurred. Check your database setup and try again.";
        }
    }
}
