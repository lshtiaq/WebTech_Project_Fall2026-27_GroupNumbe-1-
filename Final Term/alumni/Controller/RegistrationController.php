<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/AuthHelper.php";

function validateName(string $Name): string
{
    if ($Name == "") {
        return "Full name is required";
    }
    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name)) {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }
    return "";
}

function validatePhone(string $Phone): string
{
    if ($Phone == "") {
        return "Phone number is required";
    }
    if (!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone)) {
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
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

function validateBirthDate(string $BirthDate): string
{
    if ($BirthDate == "") {
        return "Date of birth is required";
    }
    $date = DateTime::createFromFormat("!Y-m-d", $BirthDate);
    $dateErrors = DateTime::getLastErrors();
    if (!$date || ($dateErrors && ($dateErrors["warning_count"] > 0 || $dateErrors["error_count"] > 0)) || $date->format("Y-m-d") !== $BirthDate) {
        return "Enter a valid date of birth";
    }
    if ($date > new DateTime("today")) {
        return "Date of birth cannot be in the future";
    }
    return "";
}

function validateAlumniID(string $AlumniID): string
{
    if ($AlumniID == "") {
        return "Alumni ID is required";
    }
    if (!preg_match("/^\d{2}-\d{5}-\d$/", $AlumniID)) {
        return "Enter a valid AIUB ID (e.g. 19-12345-1)";
    }
    return "";
}

function validateDepartment(string $Department): string
{
    $allowedDepartments = ["CSE", "EEE", "BBA", "Architecture", "English"];
    if ($Department == "") {
        return "Please select your department";
    }
    if (!in_array($Department, $allowedDepartments, true)) {
        return "Please select a valid department";
    }
    return "";
}

function validateDegree(string $Degree): string
{
    $allowedDegrees = ["BSc in Computer Science", "BSc in EEE", "BBA", "BA in English"];
    if ($Degree == "") {
        return "Please select your degree";
    }
    if (!in_array($Degree, $allowedDegrees, true)) {
        return "Please select a valid degree";
    }
    return "";
}

function validateGraduationYear(string $GraduationYear): string
{
    if ($GraduationYear == "") {
        return "Graduation year is required";
    }
    if (!filter_var($GraduationYear, FILTER_VALIDATE_INT) || (int)$GraduationYear < 2000 || (int)$GraduationYear > 2035) {
        return "Graduation year must be between 2000 and 2035";
    }
    return "";
}

function validateEmploymentStatus(string $EmploymentStatus): string
{
    $allowedStatuses = ["Employed", "Self-employed", "Seeking opportunities", "Student"];
    if ($EmploymentStatus == "") {
        return "Please select your employment status";
    }
    if (!in_array($EmploymentStatus, $allowedStatuses, true)) {
        return "Please select a valid employment status";
    }
    return "";
}

function validateLinkedInURL(string $LinkedInURL): string
{
    if ($LinkedInURL == "") {
        return "";
    }
    if (!filter_var($LinkedInURL, FILTER_VALIDATE_URL)) {
        return "Enter a valid LinkedIn URL";
    }
    $host = strtolower((string)parse_url($LinkedInURL, PHP_URL_HOST));
    if (!preg_match("/(^|\.)linkedin\.com$/", $host)) {
        return "Please enter a URL from linkedin.com";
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
        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }
    return "";
}

function validateConfirmPassword(string $Password, string $ConfirmPassword): string
{
    if ($ConfirmPassword == "") {
        return "Please confirm your password";
    }
    if ($Password !== $ConfirmPassword) {
        return "Passwords do not match";
    }
    return "";
}

$FullName = $Email = $Phone = $BirthDate = $AlumniID = "";
$Department = $Degree = $GraduationYear = $EmploymentStatus = "";
$JobTitle = $CompanyName = $LinkedInURL = "";
$Password = $ConfirmPassword = "";
$Terms = false;

$FullNameError = $EmailError = $PhoneError = $BirthDateError = $AlumniIDError = "";
$DepartmentError = $DegreeError = $GraduationYearError = $EmploymentStatusError = "";
$LinkedInURLError = $PasswordError = $ConfirmPasswordError = $TermsError = "";
$Message = "";


if (isset($_POST["checkEmail"])) {
    $Email = trim($_POST["email"] ?? "");
    $EmailError = validateEmail($Email);
    if ($EmailError == "") {
        $db = new Database();
        if ($db->userExist($Email, "")) {
            $EmailError = "Email Already Exists";
        }
    }
    echo $EmailError == "" ? "<span class='success'>Email Available</span>" : htmlspecialchars($EmailError, ENT_QUOTES, "UTF-8");
    exit();
}


if (isset($_POST["checkAlumniId"])) {
    $AlumniID = trim($_POST["alumni_id"] ?? "");
    $AlumniIDError = validateAlumniID($AlumniID);
    if ($AlumniIDError == "") {
        $db = new Database();
        if ($db->userExist("", $AlumniID)) {
            $AlumniIDError = "Alumni ID Already Exists";
        }
    }
    echo $AlumniIDError == "" ? "<span class='success'>Alumni ID Available</span>" : htmlspecialchars($AlumniIDError, ENT_QUOTES, "UTF-8");
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $FullName = trim($_POST["full_name"] ?? "");
    $Email = trim($_POST["email"] ?? "");
    $Phone = trim($_POST["phone"] ?? "");
    $BirthDate = trim($_POST["birth_date"] ?? "");
    $AlumniID = trim($_POST["alumni_id"] ?? "");
    $Department = trim($_POST["department"] ?? "");
    $Degree = trim($_POST["degree"] ?? "");
    $GraduationYear = trim($_POST["graduation_year"] ?? "");
    $EmploymentStatus = trim($_POST["employment_status"] ?? "");
    $JobTitle = trim($_POST["job_title"] ?? "");
    $CompanyName = trim($_POST["company_name"] ?? "");
    $LinkedInURL = trim($_POST["linkedin_url"] ?? "");
    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["confirm_password"] ?? "";
    $Terms = isset($_POST["terms"]);

    $FullNameError = validateName($FullName);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $BirthDateError = validateBirthDate($BirthDate);
    $AlumniIDError = validateAlumniID($AlumniID);
    $DepartmentError = validateDepartment($Department);
    $DegreeError = validateDegree($Degree);
    $GraduationYearError = validateGraduationYear($GraduationYear);
    $EmploymentStatusError = validateEmploymentStatus($EmploymentStatus);
    $LinkedInURLError = validateLinkedInURL($LinkedInURL);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);
    $TermsError = $Terms ? "" : "You must agree to the terms and conditions";

    if (
        $FullNameError == "" && $EmailError == "" && $PhoneError == "" &&
        $BirthDateError == "" && $AlumniIDError == "" && $DepartmentError == "" &&
        $DegreeError == "" && $GraduationYearError == "" && $EmploymentStatusError == "" &&
        $LinkedInURLError == "" && $PasswordError == "" && $ConfirmPasswordError == "" &&
        $TermsError == ""
    ) {
        $db = new Database();
        if ($db->userExist($Email, $AlumniID)) {
            $EmailError = "Email address or Alumni ID already exists";
            $AlumniIDError = "Email address or Alumni ID already exists";
        } else if ($db->createUser(
            $FullName,
            $Email,
            $Phone,
            $BirthDate,
            $AlumniID,
            $Department,
            $Degree,
            (int)$GraduationYear,
            $EmploymentStatus,
            $JobTitle,
            $CompanyName,
            $LinkedInURL,
            $Password
        )) {
            appendActivity([
                "event" => "user_registered",
                "email" => $Email,
                "alumni_id" => $AlumniID,
                "timestamp" => date(DATE_ATOM)
            ]);
            header("Location: alumni-login.php?registered=1");
            exit();
        } else {
            $Message = "Failed for Registration";
        }
    }
}
