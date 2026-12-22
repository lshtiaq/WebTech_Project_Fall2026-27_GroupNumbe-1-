<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(empty($_SESSION["loged_in"]) || empty($_SESSION["ID"]))
    {
        header("Location: login.php");
        exit();
    }

function getAlumniHeadline(string $JobTitle, string $CompanyName): string
{
    if($JobTitle != "" && $CompanyName != "")
        {
            return $JobTitle . " at " . $CompanyName;
        }
    if($JobTitle != "")
        {
            return $JobTitle;
        }
    if($CompanyName != "")
        {
            return $CompanyName;
        }
    return "Alumni Member";
}

function getAlumniSkills(string $SkillsRaw): array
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

function getAlumniBioPreview(string $Bio): string
{
    if(strlen($Bio) > 140)
        {
            return substr($Bio, 0, 140) . "...";
        }
    return $Bio;
}

function isValidAlumniLinkedIn(string $LinkedIn): bool
{
    if($LinkedIn == "")
        {
            return false;
        }
    $Scheme = strtolower((string)parse_url($LinkedIn, PHP_URL_SCHEME));
    $Host = strtolower((string)parse_url($LinkedIn, PHP_URL_HOST));
    if(($Scheme == "http" || $Scheme == "https") && strpos($Host, "linkedin.com") !== false)
        {
            return true;
        }
    return false;
}

$db = new Database();
$student = $db->getStudentById($_SESSION["ID"] ?? "");

if(!$student)
    {
        header("Location: logout.php");
        exit();
    }

$FullName = $student["name"] ?? "";
$AlumniList = array();
$Rows = $db->getAlumniList();

foreach($Rows as $Alumni)
    {
        $AlumniName = trim($Alumni["full_name"] ?? "");
        $JobTitle = trim($Alumni["job_title"] ?? "");
        $CompanyName = trim($Alumni["company_name"] ?? "");
        $Department = trim($Alumni["department"] ?? "");
        $Degree = trim($Alumni["degree"] ?? "");
        $GraduationYear = trim((string)($Alumni["graduation_year"] ?? ""));
        $Location = trim($Alumni["location"] ?? "");
        $Bio = trim($Alumni["professional_bio"] ?? "");
        $SkillsRaw = trim($Alumni["skills"] ?? "");
        $LinkedIn = trim($Alumni["linkedin_url"] ?? "");

        $MetaParts = array();
        if($Department != "")
            {
                $MetaParts[] = $Department;
            }
        if($Degree != "")
            {
                $MetaParts[] = $Degree;
            }
        if($GraduationYear != "")
            {
                $MetaParts[] = "Batch " . $GraduationYear;
            }

        $AlumniList[] = array(
            "Name" => $AlumniName,
            "Headline" => getAlumniHeadline($JobTitle, $CompanyName),
            "Meta" => implode(" • ", $MetaParts),
            "Location" => $Location,
            "Skills" => getAlumniSkills($SkillsRaw),
            "Bio" => getAlumniBioPreview($Bio),
            "LinkedIn" => $LinkedIn,
            "LinkedInValid" => isValidAlumniLinkedIn($LinkedIn)
        );
    }
?>
