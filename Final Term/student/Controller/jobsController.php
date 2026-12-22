<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(empty($_SESSION["loged_in"]) || empty($_SESSION["ID"]))
    {
        header("Location: login.php");
        exit();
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
    return array_slice($SkillList, 0, 4);
}

function getJobDescriptionPreview(string $Description): string
{
    if(strlen($Description) > 160)
        {
            return substr($Description, 0, 160) . "...";
        }
    return $Description;
}

function formatJobDeadline(string $Deadline): string
{
    if($Deadline == "")
        {
            return "";
        }
    $Time = strtotime($Deadline);
    if($Time == false)
        {
            return $Deadline;
        }
    return date("d M Y", $Time);
}

$db = new Database();
$student = $db->getStudentById($_SESSION["ID"] ?? "");

if(!$student)
    {
        header("Location: logout.php");
        exit();
    }

$FullName = $student["name"] ?? "";
$StudentDbId = (int)($student["id"] ?? 0);
$AppliedJobIds = $db->getStudentAppliedJobIds($StudentDbId);
$JobList = array();
$Rows = $db->getAvailableJobs();

foreach($Rows as $Job)
    {
        $JobId = (int)($Job["id"] ?? 0);
        $JobTitle = trim($Job["job_title"] ?? "");
        $CompanyName = trim($Job["company_name"] ?? "");
        $JobType = trim($Job["job_type"] ?? "");
        $WorkLocation = trim($Job["work_location"] ?? "");
        $WorkMode = trim($Job["work_mode"] ?? "");
        $SalaryRange = trim($Job["salary_range"] ?? "");
        $ExperienceLevel = trim($Job["experience_level"] ?? "");
        $Deadline = formatJobDeadline(trim($Job["application_deadline"] ?? ""));
        $Description = trim($Job["job_description"] ?? "");
        $SkillsRaw = trim($Job["required_skills"] ?? "");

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

        $JobList[] = array(
            "Id" => $JobId,
            "Title" => $JobTitle,
            "Company" => $CompanyName,
            "Meta" => implode(" | ", $MetaParts),
            "Location" => $WorkLocation,
            "Salary" => $SalaryRange,
            "Skills" => getJobSkills($SkillsRaw),
            "Description" => getJobDescriptionPreview($Description),
            "Deadline" => $Deadline,
            "Applied" => in_array($JobId, $AppliedJobIds)
        );
    }

$SuccessMessage = "";
if(($_GET["applied"] ?? "") == "1")
    {
        $SuccessMessage = "Application submitted successfully.";
    }
?>
