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
$StudentDbId = (int)($student["id"] ?? 0);
$OpenJobsCount = $db->countAvailableJobs();
$AlumniCount = $db->countAlumni();
$ApplicationCount = $db->countStudentApplications($StudentDbId);
$LatestJobs = array();
$Rows = $db->getLatestJobs(3);

foreach($Rows as $Job)
    {
        $CompanyName = trim($Job["company_name"] ?? "");
        $WorkLocation = trim($Job["work_location"] ?? "");
        $MetaParts = array();
        if($CompanyName != "")
            {
                $MetaParts[] = $CompanyName;
            }
        if($WorkLocation != "")
            {
                $MetaParts[] = $WorkLocation;
            }

        $LatestJobs[] = array(
            "Id" => (int)($Job["id"] ?? 0),
            "Title" => trim($Job["job_title"] ?? ""),
            "Meta" => implode(" | ", $MetaParts)
        );
    }
?>
