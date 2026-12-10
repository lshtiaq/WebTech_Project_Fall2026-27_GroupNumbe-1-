<?php

require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/../Model/session.php";

if (!empty($_SESSION["student_id"])) {
    header("Location: dashboard.php");
    exit();
}

$StudentID = $_COOKIE["remember_user"] ?? "";
$Password = "";
$StudentIDError = "";
$PasswordError = "";
$LoginError = "";
$Remember = isset($_COOKIE["remember_user"]);

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $StudentID = trim($_POST["StudentID"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $Remember = isset($_POST["RememberMe"]);

    if ($StudentID === "") $StudentIDError = "Student ID is required.";
    if ($Password === "") $PasswordError = "Password is required.";

    if ($StudentIDError === "" && $PasswordError === "") {
        try {
            $db = new Database();
            $student = $db->loginStudent($StudentID);

            if ($student && password_verify($Password, $student["password"])) {
                session_regenerate_id(true);
                $_SESSION["student_id"] = $student["student_id"];
                $_SESSION["full_name"] = $student["full_name"];

                $cookieOptions = [
                    "path" => "/",
                    "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                    "httponly" => true,
                    "samesite" => "Lax"
                ];

                if ($Remember) {
                    $cookieOptions["expires"] = time() + 3600;
                    setcookie("remember_user", $StudentID, $cookieOptions);
                } else {
                    $cookieOptions["expires"] = time() - 3600;
                    setcookie("remember_user", "", $cookieOptions);
                }

                header("Location: dashboard.php");
                exit();
            }
            $LoginError = "Invalid Student ID or password.";
        } catch (Throwable $error) {
            $LoginError = "A database error occurred. Check your database setup and try again.";
        }
    }
}
