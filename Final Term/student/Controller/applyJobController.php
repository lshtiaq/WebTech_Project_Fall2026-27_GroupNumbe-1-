<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(empty($_SESSION["loged_in"]) || empty($_SESSION["ID"]))
    {
        header("Location: login.php");
        exit();
    }

function validateCoverLetter(string $CoverLetter): string
{
    if(strlen($CoverLetter) > 2000)
        {
            return "Cover letter cannot be more than 2000 characters.";
        }
    return "";
}

function validatePortfolioURL(string $PortfolioURL): string
{
    if($PortfolioURL == "")
        {
            return "";
        }
    if(!filter_var($PortfolioURL, FILTER_VALIDATE_URL))
        {
            return "Enter a valid portfolio URL.";
        }
    $Scheme = strtolower((string)parse_url($PortfolioURL, PHP_URL_SCHEME));
    if($Scheme != "http" && $Scheme != "https")
        {
            return "Portfolio URL must start with http:// or https://.";
        }
    return "";
}

function validateCvFile(?array $CvFile): string
{
    if(!is_array($CvFile) || !isset($CvFile["error"]))
        {
            return "CV PDF is required.";
        }
    if(is_array($CvFile["error"]))
        {
            return "Invalid CV upload.";
        }
    if($CvFile["error"] == UPLOAD_ERR_NO_FILE)
        {
            return "CV PDF is required.";
        }
    if($CvFile["error"] != UPLOAD_ERR_OK)
        {
            return "The CV could not be uploaded.";
        }
    $TemporaryPath = $CvFile["tmp_name"] ?? "";
    if(!is_string($TemporaryPath) || !is_uploaded_file($TemporaryPath))
        {
            return "Invalid CV upload.";
        }
    $FileSize = filesize($TemporaryPath);
    if($FileSize == false || $FileSize > 5 * 1024 * 1024)
        {
            return "CV must be a PDF file no larger than 5 MB.";
        }
    $FileInfo = new finfo(FILEINFO_MIME_TYPE);
    $MimeType = $FileInfo->file($TemporaryPath);
    if(!is_string($MimeType) || $MimeType != "application/pdf")
        {
            return "Only PDF files are allowed for CV upload.";
        }
    return "";
}

function getJobSkills(string $SkillsRaw): array
{
    $SkillList = array();
    foreach(explode(",", $SkillsRaw) as $SkillItem)
        {
            $Skill = trim($SkillItem);
            if($Skill != "")
                {
                    $SkillList[] = $Skill;
                }
        }
    return $SkillList;
}

function saveCvFile(array $CvFile, string &$Error): string
{
    $UploadDirectory = __DIR__ . "/../View/Uploads/cv";
    if(!is_dir($UploadDirectory))
        {
            if(!mkdir($UploadDirectory, 0755, true) && !is_dir($UploadDirectory))
                {
                    $Error = "Unable to prepare the CV upload folder.";
                    return "";
                }
        }
    $FileName = "cv_" . date("YmdHis") . "_" . bin2hex(random_bytes(6)) . ".pdf";
    if(!move_uploaded_file($CvFile["tmp_name"], $UploadDirectory . "/" . $FileName))
        {
            $Error = "Unable to save the uploaded CV.";
            return "";
        }
    return "View/Uploads/cv/" . $FileName;
}

$db = new Database();
$student = $db->getStudentById($_SESSION["ID"] ?? "");

if(!$student)
    {
        header("Location: logout.php");
        exit();
    }

$JobId = (int)($_GET["job_id"] ?? $_POST["job_id"] ?? 0);
$StudentDbId = (int)($student["id"] ?? 0);
$Job = $JobId > 0 ? $db->getJobById($JobId) : null;
$DeadlineTime = $Job ? strtotime($Job["application_deadline"] ?? "") : false;

if(!$Job || ($Job["status"] ?? "") != "Approved" || $DeadlineTime == false || $DeadlineTime < strtotime(date("Y-m-d")))
    {
        header("Location: jobs.php");
        exit();
    }

if($db->studentHasApplied($JobId, $StudentDbId))
    {
        header("Location: jobs.php");
        exit();
    }

$FullName = $student["name"] ?? "";
$ApplicantName = $student["name"] ?? "";
$Email = $student["email"] ?? "";
$Phone = $student["phone"] ?? "";
$AppliedPosition = trim($Job["job_title"] ?? "");
$CompanyName = trim($Job["company_name"] ?? "");
$WorkLocation = trim($Job["work_location"] ?? "");
$WorkMode = trim($Job["work_mode"] ?? "");
$JobType = trim($Job["job_type"] ?? "");
$ExperienceLevel = trim($Job["experience_level"] ?? "");
$SalaryRange = trim($Job["salary_range"] ?? "");
$JobDescription = trim($Job["job_description"] ?? "");
$JobSkills = getJobSkills(trim($Job["required_skills"] ?? ""));
$Deadline = date("d M Y", $DeadlineTime);
$MetaParts = array();
if($JobType != "")
    {
        $MetaParts[] = $JobType;
    }
if($WorkMode != "")
    {
        $MetaParts[] = $WorkMode;
    }
if($ExperienceLevel != "")
    {
        $MetaParts[] = $ExperienceLevel;
    }
$JobMeta = implode(" | ", $MetaParts);
$CoverLetter = "";
$PortfolioURL = "";
$CvError = $CoverLetterError = $PortfolioError = $Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $CoverLetter = trim($_POST["CoverLetter"] ?? "");
        $PortfolioURL = trim($_POST["PortfolioURL"] ?? "");
        $CvFile = $_FILES["CV"] ?? null;

        $CoverLetterError = validateCoverLetter($CoverLetter);
        $PortfolioError = validatePortfolioURL($PortfolioURL);
        $CvError = validateCvFile($CvFile);

        if($CoverLetterError == "" && $PortfolioError == "" && $CvError == "")
            {
                $CvPath = saveCvFile($CvFile, $CvError);
                if($CvError == "")
                    {
                        $Saved = $db->createStudentApplication($JobId, $StudentDbId, $ApplicantName, $AppliedPosition, $Email, $Phone, $CvPath, $CoverLetter, $PortfolioURL);
                        if($Saved)
                            {
                                header("Location: jobs.php?applied=1");
                                exit();
                            }
                        if(file_exists(__DIR__ . "/../" . $CvPath))
                            {
                                unlink(__DIR__ . "/../" . $CvPath);
                            }
                        $Message = "Could not submit application. Please try again.";
                    }
            }
    }
?>
