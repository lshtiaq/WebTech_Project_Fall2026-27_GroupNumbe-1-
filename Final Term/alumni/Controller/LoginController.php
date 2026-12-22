<?php
require_once __DIR__ . "/../Model/db.php";
session_start();


if (!empty($_SESSION["loged_in"]) && !empty($_SESSION["alumni_id"])) {
    header("Location: alumni-dashboard.php");
    exit();
}

function validateEmail(string $Email): string
{
    if ($Email == "") {
        return "Email address is required";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a valid email address";
    }
    return "";
}

function validatePassword(string $Password): string
{
    if ($Password == "") {
        return "Password is required";
    }
    if (strlen($Password) < 8) {
        return "Password must be at least 8 characters";
    }


    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Please follow the rules";
    }
    return "";
}

$Email = "";
$Password = "";
$EmailError = "";
$PasswordError = "";
$Message = "";
$MessageType = "error";
$Remember = false;


if (isset($_COOKIE["remember_email"])) {
    $Email = $_COOKIE["remember_email"];
    $Remember = true;
}

if (isset($_GET["registered"])) {
    $Message = "Registration successful. Please log in.";
    $MessageType = "success";
}

if (isset($_GET["logout"])) {
    $Message = "You have been logged out successfully.";
    $MessageType = "success";
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Email = trim($_POST["email"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember_me"]);

    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);

    if ($EmailError == "" && $PasswordError == "") {
        $db = new Database();
        $user = $db->loginUser($Email, $Password);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION["loged_in"] = true;
            $_SESSION["user_role"] = "alumni";
            $_SESSION["alumni_id"] = (int)$user["id"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["employment_status"] = $user["employment_status"] ?? "";
            $_SESSION["job_title"] = $user["job_title"] ?? "";
            $_SESSION["profile_image"] = $user["profile_image"] ?? "";

            if ($Remember) {
                setcookie("remember_email", $Email, time() + 3600, "/");
            } else {
                setcookie("remember_email", "", time() - 3600, "/");
            }

            header("Location: alumni-dashboard.php");
            exit();
        } else {
            $Message = "Invalid email address or password";
            $MessageType = "error";
        }
    }
}
