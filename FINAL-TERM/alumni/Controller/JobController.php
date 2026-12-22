<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/AuthHelper.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (isset($_POST["ajax_job_filter"])) {
    header("Content-Type: application/json; charset=UTF-8");
    if (empty($_SESSION["loged_in"]) || empty($_SESSION["alumni_id"])) {
        http_response_code(401);
        echo json_encode(["error" => "Unauthorized"]);
        exit();
    }

    $title = trim($_POST["title"] ?? "");
    $company = trim($_POST["company"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $jobType = trim($_POST["job_type"] ?? "");
    $industry = trim($_POST["industry"] ?? "");

    $db = new Database();
    $jobs = $db->getPublicJobs($title, $company, $location, $jobType, $industry);
    echo json_encode(["items" => $jobs]);
    exit();
}


if (isset($_POST["ajax_manage_jobs"])) {
    header("Content-Type: application/json; charset=UTF-8");
    if (empty($_SESSION["loged_in"]) || empty($_SESSION["alumni_id"])) {
        http_response_code(401);
        echo json_encode(["error" => "Unauthorized"]);
        exit();
    }

    $db = new Database();
    if (!isAlumniEmployed($db)) {
        http_response_code(403);
        echo json_encode(["error" => "Only employed alumni can manage job posts."]);
        exit();
    }

    $status = trim($_POST["status"] ?? "");
    $jobs = $db->getJobsByAlumni((int)$_SESSION["alumni_id"], $status);
    foreach ($jobs as &$job) {
        $job["badge_class"] = getStatusBadgeClass($job["status"] ?? "");
        $job["posted_date_fmt"] = date("d M Y", strtotime($job["posted_date"]));
        $job["deadline_fmt"] = date("d M Y", strtotime($job["application_deadline"]));
    }
    echo json_encode(["items" => $jobs]);
    exit();
}

requireAlumniLogin();
$db = new Database();
$currentAlumniId = (int)$_SESSION["alumni_id"];
$canManageJobs = isAlumniEmployed($db);
$currentPage = basename($_SERVER["PHP_SELF"] ?? "");

if (!$canManageJobs && ($currentPage === "post-job.php" || $currentPage === "manage-jobs.php" || isset($_POST["post_job_submit"]))) {
    header("Location: alumni-dashboard.php?error=employed_only");
    exit();
}


$filterTitle = trim($_GET["title"] ?? "");
$filterCompany = trim($_GET["company"] ?? "");
$filterLocation = trim($_GET["location"] ?? "");
$filterJobType = trim($_GET["job_type"] ?? "");
$filterIndustry = trim($_GET["industry"] ?? "");
$publicJobs = $db->getPublicJobs($filterTitle, $filterCompany, $filterLocation, $filterJobType, $filterIndustry);


$filterStatus = trim($_GET["status"] ?? "");
$managedJobs = $db->getJobsByAlumni($currentAlumniId, $filterStatus);


$jobDetail = null;
if (isset($_GET["id"])) {
    $jobDetail = $db->getJobById((int)$_GET["id"]);
}
if (!$jobDetail) {
    $jobDetail = $db->getFirstJob();
}


$EditJobId = isset($_GET["edit"]) ? (int)$_GET["edit"] : 0;
$CompanyName = "";
$CompanyWebsite = "";
$CompanyEmail = "";
$CompanyAddress = "";
$Industry = "Technology";
$CompanyLogoPath = "";
$JobTitle = "";
$JobCategory = "Engineering";
$JobType = "Full-time";
$WorkLocation = "";
$WorkMode = "On-site";
$Vacancies = "1";
$SalaryRange = "";
$ExperienceLevel = "1-3 Years";
$ApplicationDeadline = "";
$JobDescription = "";
$Responsibilities = "";
$EducationalRequirements = "";
$RequiredSkills = "";
$AdditionalRequirements = "";
$ApplicationEmail = "";
$CvSubmissionOption = "Portal upload";
$ExternalApplicationUrl = "";

if ($EditJobId > 0) {
    $existingJob = $db->getJobById($EditJobId);
    if ($existingJob && (int)$existingJob["posted_by_alumni_id"] === $currentAlumniId) {
        $CompanyName = $existingJob["company_name"] ?? "";
        $CompanyWebsite = $existingJob["company_website"] ?? "";
        $CompanyEmail = $existingJob["company_email"] ?? "";
        $CompanyAddress = $existingJob["company_address"] ?? "";
        $Industry = $existingJob["industry"] ?? "Technology";
        $CompanyLogoPath = $existingJob["company_logo_path"] ?? "";
        $JobTitle = $existingJob["job_title"] ?? "";
        $JobCategory = $existingJob["job_category"] ?? "Engineering";
        $JobType = $existingJob["job_type"] ?? "Full-time";
        $WorkLocation = $existingJob["work_location"] ?? "";
        $WorkMode = $existingJob["work_mode"] ?? "On-site";
        $Vacancies = (string)($existingJob["vacancies"] ?? 1);
        $SalaryRange = $existingJob["salary_range"] ?? "";
        $ExperienceLevel = $existingJob["experience_level"] ?? "1-3 Years";
        $ApplicationDeadline = $existingJob["application_deadline"] ?? "";
        $JobDescription = $existingJob["job_description"] ?? "";
        $Responsibilities = $existingJob["responsibilities"] ?? "";
        $EducationalRequirements = $existingJob["educational_requirements"] ?? "";
        $RequiredSkills = $existingJob["required_skills"] ?? "";
        $AdditionalRequirements = $existingJob["additional_requirements"] ?? "";
        $ApplicationEmail = $existingJob["application_email"] ?? "";
        $CvSubmissionOption = $existingJob["cv_submission_option"] ?? "Portal upload";
        $ExternalApplicationUrl = $existingJob["external_application_url"] ?? "";
    } else {
        $EditJobId = 0;
    }
}

$CompanyNameError = $CompanyEmailError = $JobTitleError = $WorkLocationError = "";
$VacanciesError = $DeadlineError = $JobDescriptionError = $LogoError = "";
$JobMessage = "";

if (isset($_GET["saved"])) {
    $JobMessage = "Job post saved successfully.";
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["post_job_submit"])) {
    $EditJobId = (int)($_POST["edit_job_id"] ?? 0);
    $CompanyName = trim($_POST["company_name"] ?? "");
    $CompanyWebsite = trim($_POST["company_website"] ?? "");
    $CompanyEmail = trim($_POST["company_email"] ?? "");
    $CompanyAddress = trim($_POST["company_address"] ?? "");
    $Industry = trim($_POST["industry"] ?? "Technology");
    $JobTitle = trim($_POST["job_title"] ?? "");
    $JobCategory = trim($_POST["job_category"] ?? "Engineering");
    $JobType = trim($_POST["job_type"] ?? "Full-time");
    $WorkLocation = trim($_POST["work_location"] ?? "");
    $WorkMode = trim($_POST["work_mode"] ?? "On-site");
    $Vacancies = trim($_POST["vacancies"] ?? "1");
    $SalaryRange = trim($_POST["salary_range"] ?? "");
    $ExperienceLevel = trim($_POST["experience_level"] ?? "1-3 Years");
    $ApplicationDeadline = trim($_POST["application_deadline"] ?? "");
    $JobDescription = trim($_POST["job_description"] ?? "");
    $Responsibilities = trim($_POST["responsibilities"] ?? "");
    $EducationalRequirements = trim($_POST["educational_requirements"] ?? "");
    $RequiredSkills = trim($_POST["required_skills"] ?? "");
    $AdditionalRequirements = trim($_POST["additional_requirements"] ?? "");
    $ApplicationEmail = trim($_POST["application_email"] ?? "");
    $CvSubmissionOption = trim($_POST["cv_submission_option"] ?? "Portal upload");
    $ExternalApplicationUrl = trim($_POST["external_application_url"] ?? "");
    $submitAction = $_POST["submit_action"] ?? "Approved";
    $statusValue = ($submitAction === "Draft") ? "Draft" : "Approved";

    if ($CompanyName == "") {
        $CompanyNameError = "Company name is required";
    }
    if ($CompanyEmail !== "" && !filter_var($CompanyEmail, FILTER_VALIDATE_EMAIL)) {
        $CompanyEmailError = "Enter a valid company email";
    }
    if ($JobTitle == "") {
        $JobTitleError = "Job title is required";
    }
    if ($WorkLocation == "") {
        $WorkLocationError = "Work location is required";
    }
    if (!filter_var($Vacancies, FILTER_VALIDATE_INT) || (int)$Vacancies < 1) {
        $VacanciesError = "Vacancies must be at least 1";
    }
    if ($ApplicationDeadline == "") {
        $DeadlineError = "Application deadline is required";
    }
    if ($JobDescription == "") {
        $JobDescriptionError = "Job description is required";
    }

    $logoFile = $_FILES["company_logo"] ?? null;
    $logoExt = "";
    $allowedLogos = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/gif" => "gif",
        "image/webp" => "webp"
    ];
    $LogoError = validateUploadedFile($logoFile, $allowedLogos, $logoExt);

    if ($EditJobId > 0 && $CompanyLogoPath === "") {
        $existingForLogo = $db->getJobById($EditJobId);
        if ($existingForLogo && (int)$existingForLogo["posted_by_alumni_id"] === $currentAlumniId) {
            $CompanyLogoPath = $existingForLogo["company_logo_path"] ?? "";
        }
    }

    if (
        $CompanyNameError == "" && $CompanyEmailError == "" && $JobTitleError == "" &&
        $WorkLocationError == "" && $VacanciesError == "" && $DeadlineError == "" &&
        $JobDescriptionError == "" && $LogoError == ""
    ) {
        $storedLogo = $CompanyLogoPath;
        if ($logoFile !== null && ($logoFile["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $savedPath = saveUploadedFile($logoFile, $logoExt, $LogoError);
            if ($savedPath !== null) {
                $storedLogo = $savedPath;
            }
        }

        if ($LogoError == "") {
            $jobPayload = [
                "posted_by_alumni_id" => $currentAlumniId,
                "company_name" => $CompanyName,
                "company_short_code" => getCompanyShortCode($CompanyName),
                "company_logo_class" => "company-logo--abc",
                "company_logo_path" => $storedLogo !== "" ? $storedLogo : null,
                "company_website" => $CompanyWebsite,
                "company_email" => $CompanyEmail,
                "company_address" => $CompanyAddress,
                "industry" => $Industry,
                "job_title" => $JobTitle,
                "job_category" => $JobCategory,
                "job_type" => $JobType,
                "work_location" => $WorkLocation,
                "work_mode" => $WorkMode,
                "vacancies" => (int)$Vacancies,
                "salary_range" => $SalaryRange,
                "experience_level" => $ExperienceLevel,
                "application_deadline" => $ApplicationDeadline,
                "job_description" => $JobDescription,
                "responsibilities" => $Responsibilities,
                "educational_requirements" => $EducationalRequirements,
                "required_skills" => $RequiredSkills,
                "additional_requirements" => $AdditionalRequirements,
                "application_email" => $ApplicationEmail,
                "cv_submission_option" => $CvSubmissionOption,
                "external_application_url" => $ExternalApplicationUrl,
                "status" => $statusValue,
                "posted_date" => date("Y-m-d")
            ];

            if ($EditJobId > 0) {
                $ok = $db->updateJob($EditJobId, $currentAlumniId, $jobPayload);
                $eventName = "job_updated";
                $notifTitle = "Job post edited";
                $notifDesc = "Your " . $JobTitle . " job post was updated.";
            } else {
                $ok = $db->createJob($jobPayload);
                $eventName = "job_posted";
                $notifTitle = $statusValue === "Draft" ? "Job saved as draft" : "Job published";
                $notifDesc = $JobTitle . " at " . $CompanyName . " (" . $statusValue . ").";
            }

            if ($ok) {
                $db->addNotification($currentAlumniId, $notifTitle, $notifDesc, "Today", getStatusBadgeClass($statusValue), "Just now");
                appendActivity([
                    "event" => $eventName,
                    "job_title" => $JobTitle,
                    "company_name" => $CompanyName,
                    "status" => $statusValue,
                    "timestamp" => date(DATE_ATOM)
                ]);
                header("Location: manage-jobs.php?saved=1");
                exit();
            } else {
                $JobMessage = "Unable to save job post. Please try again.";
            }
        }
    }
}
