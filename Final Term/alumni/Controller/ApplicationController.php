<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/AuthHelper.php";

requireAlumniLogin();

$db = new Database();
$currentAlumniId = (int)$_SESSION["alumni_id"];
$currentProfile = $db->getAlumniById($currentAlumniId);


$jobId = isset($_GET["job_id"]) ? (int)$_GET["job_id"] : (int)($_POST["job_id"] ?? 0);
$targetJob = $jobId > 0 ? $db->getJobById($jobId) : $db->getFirstJob();
$jobId = $targetJob ? (int)$targetJob["id"] : 0;

$ApplicantName = $currentProfile["full_name"] ?? ($_SESSION["full_name"] ?? "");
$AppliedPosition = $targetJob["job_title"] ?? "";
$Email = $currentProfile["email"] ?? ($_SESSION["email"] ?? "");
$Phone = $currentProfile["phone"] ?? "";
$CoverLetter = "";
$PortfolioURL = $currentProfile["website"] ?? "";

$ApplicantNameError = $AppliedPositionError = $EmailError = $PhoneError = $CvError = $PortfolioError = "";
$ApplicationMessage = "";

if (isset($_GET["applied"])) {
    $ApplicationMessage = "Application submitted successfully.";
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["apply_job_submit"])) {
    $ApplicantName = trim($_POST["applicant_name"] ?? "");
    $AppliedPosition = trim($_POST["applied_position"] ?? "");
    $Email = trim($_POST["email"] ?? "");
    $Phone = trim($_POST["phone"] ?? "");
    $CoverLetter = trim($_POST["cover_letter"] ?? "");
    $PortfolioURL = trim($_POST["portfolio_url"] ?? "");

    if ($ApplicantName == "") {
        $ApplicantNameError = "Applicant name is required";
    }
    if ($AppliedPosition == "") {
        $AppliedPositionError = "Applied position is required";
    }
    if ($Email == "" || !filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $EmailError = "Enter a valid email address";
    }
    $cleanPhone = str_replace(" ", "", $Phone);
    if ($Phone == "" || !preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $cleanPhone)) {
        $PhoneError = "Enter a valid Bangladeshi phone number";
    }
    if ($PortfolioURL !== "" && !filter_var($PortfolioURL, FILTER_VALIDATE_URL)) {
        $PortfolioError = "Enter a valid portfolio URL";
    }

    
    $cvFile = $_FILES["cv_file"] ?? null;
    $cvExt = "";
    $allowedPdf = ["application/pdf" => "pdf"];
    $CvError = validateUploadedFile($cvFile, $allowedPdf, $cvExt);
    if ($CvError === "Unsupported file type") {
        $CvError = "Only PDF files are allowed for CV upload";
    }

    if (
        $ApplicantNameError == "" && $AppliedPositionError == "" &&
        $EmailError == "" && $PhoneError == "" &&
        $CvError == "" && $PortfolioError == "" && $jobId > 0
    ) {
        $cvPath = null;
        if ($cvFile !== null && ($cvFile["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $cvPath = saveUploadedFile($cvFile, $cvExt, $CvError);
        }

        if ($CvError == "") {
            $saved = $db->createApplication(
                $jobId,
                $currentAlumniId,
                $ApplicantName,
                $AppliedPosition,
                $Email,
                $Phone,
                $cvPath,
                $CoverLetter,
                $PortfolioURL
            );

            if ($saved) {
                $db->addNotification(
                    $currentAlumniId,
                    "Application submitted",
                    "You applied for " . $AppliedPosition . " at " . ($targetJob["company_name"] ?? "Company") . ".",
                    "Today",
                    "badge--under-review",
                    "Just now"
                );
                appendActivity([
                    "event" => "job_applied",
                    "job_id" => $jobId,
                    "position" => $AppliedPosition,
                    "cv_path" => $cvPath,
                    "timestamp" => date(DATE_ATOM)
                ]);
                header("Location: my-applications.php?applied=1");
                exit();
            } else {
                $ApplicationMessage = "Could not submit application. Please try again.";
            }
        }
    }
}

$applications = $db->getApplicationsByAlumni($currentAlumniId);
