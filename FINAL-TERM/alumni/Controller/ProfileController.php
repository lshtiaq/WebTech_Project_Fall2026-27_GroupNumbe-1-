<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/AuthHelper.php";

requireAlumniLogin();

$db = new Database();
$currentAlumniId = (int)$_SESSION["alumni_id"];
$viewId = isset($_GET["id"]) ? (int)$_GET["id"] : $currentAlumniId;
$isOwnProfile = ($viewId === $currentAlumniId);

$profile = $db->getAlumniById($viewId);
if (!$profile) {
    $profile = $db->getAlumniById($currentAlumniId);
    $isOwnProfile = true;
}

$FullName = $profile["full_name"] ?? "";
$Email = $profile["email"] ?? "";
$Phone = $profile["phone"] ?? "";
$LinkedInURL = $profile["linkedin_url"] ?? "";
$AlumniID = $profile["alumni_id"] ?? "";
$Department = $profile["department"] ?? "";
$GraduationYear = (string)($profile["graduation_year"] ?? "");
$CGPA = $profile["cgpa"] !== null ? (string)$profile["cgpa"] : "";
$EmploymentStatus = $profile["employment_status"] ?? "";
$JobTitle = $profile["job_title"] ?? "";
$CompanyName = $profile["company_name"] ?? "";
$Location = $profile["location"] ?? "";
$ProfessionalBio = $profile["professional_bio"] ?? "";
$Skills = $profile["skills"] ?? "";
$Website = $profile["website"] ?? "";
$ProfileImage = $profile["profile_image"] ?? "";

$FullNameError = $EmailError = $PhoneError = $LinkedInURLError = "";
$AlumniIDError = $DepartmentError = $GraduationYearError = $CGPAError = "";
$EmploymentStatusError = $WebsiteError = $PhotoError = $PasswordError = "";
$Message = "";
$MessageType = "success";

if (isset($_GET["updated"])) {
    $Message = "Profile updated successfully.";
    $MessageType = "success";
}

function validateProfileName(string $Name): string
{
    if ($Name == "") {
        return "Full name is required";
    }
    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name)) {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }
    return "";
}

function validateProfileEmail(string $Email): string
{
    if ($Email == "") {
        return "Email address is required";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a valid email address";
    }
    return "";
}

function validateProfilePhone(string $Phone): string
{
    if ($Phone == "") {
        return "Phone number is required";
    }
    $cleanPhone = str_replace(" ", "", $Phone);
    if (!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $cleanPhone)) {
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
}

function validateProfileAlumniID(string $AlumniID): string
{
    if ($AlumniID == "") {
        return "Alumni ID is required";
    }
    if (!preg_match("/^\d{2}-\d{5}-\d$/", $AlumniID)) {
        return "Enter a valid AIUB ID (e.g. 19-12345-1)";
    }
    return "";
}

function validateProfileCGPA(string $CGPA): string
{
    if ($CGPA == "") {
        return "";
    }
    if (!is_numeric($CGPA) || (float)$CGPA < 0 || (float)$CGPA > 4) {
        return "CGPA must be between 0.00 and 4.00";
    }
    return "";
}

function validateProfileURL(string $Url, bool $linkedinOnly = false): string
{
    if ($Url == "") {
        return "";
    }
    if (!filter_var($Url, FILTER_VALIDATE_URL)) {
        return "Enter a valid URL (starting with https://)";
    }
    if ($linkedinOnly) {
        $host = strtolower((string)parse_url($Url, PHP_URL_HOST));
        if (!preg_match("/(^|\.)linkedin\.com$/", $host)) {
            return "Please enter a URL from linkedin.com";
        }
    }
    return "";
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["update_profile"])) {
    $FullName = trim($_POST["full_name"] ?? "");
    $Email = trim($_POST["email"] ?? "");
    $Phone = trim($_POST["phone"] ?? "");
    $LinkedInURL = trim($_POST["linkedin_url"] ?? "");
    $AlumniID = trim($_POST["alumni_id"] ?? "");
    $Department = trim($_POST["department"] ?? "");
    $GraduationYear = trim($_POST["graduation_year"] ?? "");
    $CGPA = trim($_POST["cgpa"] ?? "");
    $EmploymentStatus = trim($_POST["employment_status"] ?? "");
    $JobTitle = trim($_POST["job_title"] ?? "");
    $CompanyName = trim($_POST["company_name"] ?? "");
    $Location = trim($_POST["location"] ?? "");
    $ProfessionalBio = trim($_POST["professional_bio"] ?? "");
    $Skills = trim($_POST["skills"] ?? "");
    $Website = trim($_POST["website"] ?? "");
    $CurrentPassword = $_POST["current_password"] ?? "";
    $NewPassword = $_POST["new_password"] ?? "";

    $FullNameError = validateProfileName($FullName);
    $EmailError = validateProfileEmail($Email);
    $PhoneError = validateProfilePhone($Phone);
    $LinkedInURLError = validateProfileURL($LinkedInURL, true);
    $AlumniIDError = validateProfileAlumniID($AlumniID);
    $CGPAError = validateProfileCGPA($CGPA);
    $WebsiteError = validateProfileURL($Website, false);

    if ($Department == "") {
        $DepartmentError = "Please select your department";
    }
    if ($GraduationYear == "" || !filter_var($GraduationYear, FILTER_VALIDATE_INT) || (int)$GraduationYear < 2000 || (int)$GraduationYear > 2035) {
        $GraduationYearError = "Graduation year must be between 2000 and 2035";
    }
    if ($EmploymentStatus == "") {
        $EmploymentStatusError = "Please select your employment status";
    }

    if ($EmailError == "" && $db->emailExistForOther($Email, $currentAlumniId)) {
        $EmailError = "Email address is already in use";
    }
    if ($AlumniIDError == "" && $db->alumniIdExistForOther($AlumniID, $currentAlumniId)) {
        $AlumniIDError = "Alumni ID is already in use";
    }


    $shouldChangePassword = ($CurrentPassword !== "" || $NewPassword !== "");
    if ($shouldChangePassword) {
        if (!password_verify($CurrentPassword, $profile["password"])) {
            $PasswordError = "Current password is incorrect";
        } else if (strlen($NewPassword) < 8 || !preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $NewPassword)) {
            $PasswordError = "New password must be 8+ chars with uppercase, lowercase, number and special character";
        }
    }

    
    $photoFile = $_FILES["profile_image"] ?? null;
    $photoExt = "";
    $allowedImages = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/gif" => "gif",
        "image/webp" => "webp"
    ];
    $PhotoError = validateUploadedFile($photoFile, $allowedImages, $photoExt);

    if (
        $FullNameError == "" && $EmailError == "" && $PhoneError == "" &&
        $LinkedInURLError == "" && $AlumniIDError == "" && $DepartmentError == "" &&
        $GraduationYearError == "" && $CGPAError == "" && $EmploymentStatusError == "" &&
        $WebsiteError == "" && $PhotoError == "" && $PasswordError == ""
    ) {
        $newPhotoPath = $ProfileImage;
        if ($photoFile !== null && ($photoFile["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $savedPath = saveUploadedFile($photoFile, $photoExt, $PhotoError);
            if ($savedPath !== null) {
                $newPhotoPath = $savedPath;
            }
        }

        if ($PhotoError == "") {
            $cgpaValue = $CGPA !== "" ? $CGPA : null;
            $updated = $db->updateAlumniProfile(
                $currentAlumniId,
                $FullName,
                $Email,
                $Phone,
                $LinkedInURL,
                $AlumniID,
                $Department,
                (int)$GraduationYear,
                $cgpaValue,
                $EmploymentStatus,
                $JobTitle,
                $CompanyName,
                $Location,
                $ProfessionalBio,
                $Skills,
                $Website,
                $newPhotoPath
            );

            if ($updated) {
                if ($shouldChangePassword) {
                    $db->updateAlumniPassword($currentAlumniId, $NewPassword);
                }

                $_SESSION["full_name"] = $FullName;
                $_SESSION["email"] = $Email;
                $_SESSION["employment_status"] = $EmploymentStatus;
                $_SESSION["job_title"] = $JobTitle;
                $_SESSION["profile_image"] = $newPhotoPath ?? "";

                appendActivity([
                    "event" => "profile_updated",
                    "email" => $Email,
                    "timestamp" => date(DATE_ATOM)
                ]);

                header("Location: alumni-profile.php?updated=1");
                exit();
            } else {
                $Message = "Could not save profile changes.";
                $MessageType = "error";
            }
        }
    }
}
