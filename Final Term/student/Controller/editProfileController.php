<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(empty($_SESSION["loged_in"]) || empty($_SESSION["ID"]))
    {
        header("Location: login.php");
        exit();
    }

function validateName(string $Name): string
{
    if($Name == "")
        {
            return "* Please enter your full name.";
        }
    if(strlen($Name) < 6 || !preg_match("/^[A-Za-z][A-Za-z .'-]*$/", $Name))
        {
            return "Name must contain at least 6 letters and valid characters.";
        }
    if(strlen($Name) > 20)
        {
            return "Name must be less than 20 letters and valid characters.";
        }
    return "";
}

function validateEmail(string $Email): string
{
    if($Email == "")
        {
            return "* Please enter your email.";
        }
    if(!preg_match("/^[^\s@]+@student\.aiub\.edu$/i", $Email))
        {
            return "Enter a valid AIUB student email address.";
        }
    return "";
}

function validatePhone(string $Phone): string
{
    if($Phone == "")
        {
            return "* Please enter your phone number.";
        }
    if(!preg_match("/^01[3-9][0-9]{8}$/", $Phone))
        {
            return "Enter a valid 11-digit Bangladeshi mobile number.";
        }
    return "";
}

function validateDepartment(string $Department): string
{
    if($Department == "")
        {
            return "Please select your department.";
        }
    if(!in_array($Department, ["CS", "CSE", "EEE", "BBA", "IPE"]))
        {
            return "Please select a valid department.";
        }
    return "";
}

function validateCGPA(string $CGPA): string
{
    if($CGPA == "")
        {
            return "* Please enter your CGPA.";
        }
    if(!preg_match("/^[0-4](\.\d{1,2})?$/", $CGPA) || floatval($CGPA) < 0 || floatval($CGPA) > 4)
        {
            return "CGPA must be between 0.00 and 4.00 (maximum 2 decimal places).";
        }
    return "";
}

function validateGraduationYear(string $Year): string
{
    $CurrentYear = intval(date("Y"));
    if($Year == "")
        {
            return "* Please enter your graduation year.";
        }
    if(!preg_match("/^[0-9]{4}$/", $Year) || intval($Year) < $CurrentYear || intval($Year) > $CurrentYear + 10)
        {
            return "Enter a valid graduation year between " . $CurrentYear . " and " . ($CurrentYear + 10) . ".";
        }
    return "";
}

function validateSkills(string $Skills): string
{
    if($Skills == "")
        {
            return "* Please enter at least one skill.";
        }
    return "";
}

function validateLinkedIn(string $LinkedIn): string
{
    if($LinkedIn == "")
        {
            return "";
        }
    if(!preg_match("/^https:\/\/(www\.)?linkedin\.com\/in\/[A-Za-z0-9_-]+\/?$/i", $LinkedIn))
        {
            return "Enter a valid LinkedIn profile URL.";
        }
    return "";
}

function validateBio(string $Bio): string
{
    if(strlen($Bio) > 200)
        {
            return "Bio cannot contain more than 200 characters.";
        }
    return "";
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
$Department = $student["department"] ?? "CS";
$CGPA = $student["cgpa"] ?? "";
$GraduationYear = $student["graduation_yr"] ?? "";
$Skills = $student["skills"] ?? "";
$LinkedIn = $student["linkedin"] ?? "";
$Bio = $student["bio"] ?? "";

$NameError = "";
$EmailError = "";
$PhoneError = "";
$DepartmentError = "";
$CGPAError = "";
$YearError = "";
$SkillsError = "";
$LinkedInError = "";
$BioError = "";
$Message = "";


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $FullName = trim($_POST["FullName"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $Phone = trim($_POST["Phone"] ?? "");
        $Department = $_POST["Department"] ?? "";
        $CGPA = trim($_POST["CGPA"] ?? "");
        $GraduationYear = trim($_POST["GraduationYear"] ?? "");
        $Skills = trim($_POST["Skills"] ?? "");
        $LinkedIn = trim($_POST["LinkedIn"] ?? "");
        $Bio = trim($_POST["Bio"] ?? "");

        $NameError = validateName($FullName);
        $EmailError = validateEmail($Email);
        $PhoneError = validatePhone($Phone);
        $DepartmentError = validateDepartment($Department);
        $CGPAError = validateCGPA($CGPA);
        $YearError = validateGraduationYear($GraduationYear);
        $SkillsError = validateSkills($Skills);
        $LinkedInError = validateLinkedIn($LinkedIn);
        $BioError = validateBio($Bio);

        if($NameError == "" && $EmailError == "" && $PhoneError == "" && $DepartmentError == "" && $CGPAError == "" && $YearError == "" && $SkillsError == "" && $LinkedInError == "" && $BioError == "")
            {
                if($db->emailExist($Email, $StudentID))
                    {
                        $EmailError = "Email Already Exists";
                    }
                else if($db->updateStudent($StudentID, $FullName, $Email, $Phone, $Department, $CGPA, $GraduationYear, $Skills, $LinkedIn, $Bio))
                    {
                        $_SESSION["name"] = $FullName;
                        header("Location: profile.php");
                        exit();
                    }
                else
                    {
                        $Message = "Failed to update profile!";
                    }
            }
    }

?>
