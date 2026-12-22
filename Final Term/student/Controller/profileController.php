<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(empty($_SESSION["loged_in"]) || empty($_SESSION["ID"]))
    {
        header("Location: login.php");
        exit();
    }

$db = new Database();
$student = $db->getStudentById($_SESSION["ID"] ?? "");

if(!$student)
    {
        header("Location: logout.php");
        exit();
    }

$FullName = $student["name"] ?? "";
$StudentID = $student["student_id"] ?? "";
$Email = $student["email"] ?? "";
$Phone = $student["phone"] ?? "";
$Department = $student["department"] ?? "";
$CGPA = $student["cgpa"] ?? "";
$GraduationYear = $student["graduation_yr"] ?? "";
$Skills = $student["skills"] ?? "";
$LinkedIn = $student["linkedin"] ?? "";
$Bio = $student["bio"] ?? "";
?>
