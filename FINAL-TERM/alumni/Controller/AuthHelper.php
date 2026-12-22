<?php

function requireAlumniLogin(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION["loged_in"]) || empty($_SESSION["alumni_id"])) {
        header("Location: alumni-login.php");
        exit();
    }
}

function isAlumniEmployed(?Database $db = null): bool
{
    $status = $_SESSION["employment_status"] ?? "";
    if ($status === "" && $db !== null && !empty($_SESSION["alumni_id"])) {
        $profile = $db->getAlumniById((int)$_SESSION["alumni_id"]);
        $status = $profile["employment_status"] ?? "";
        $_SESSION["employment_status"] = $status;
    }
    return strtolower(trim($status)) === "employed";
}

function getNameInitials(string $fullName): string
{
    $parts = preg_split("/\s+/", trim($fullName));
    $initials = "";
    foreach (array_slice($parts, 0, 2) as $part) {
        if ($part !== "") {
            $initials .= strtoupper(substr($part, 0, 1));
        }
    }
    return $initials !== "" ? $initials : "AL";
}

function getStatusBadgeClass(string $status): string
{
    $key = strtolower(trim($status));
    if ($key === "approved") {
        return "badge--approved";
    }
    if ($key === "pending") {
        return "badge--pending";
    }
    if ($key === "rejected") {
        return "badge--rejected";
    }
    if ($key === "draft" || $key === "closed") {
        return "badge--draft";
    }
    if ($key === "accepted") {
        return "badge--accepted";
    }
    if ($key === "shortlisted") {
        return "badge--shortlisted";
    }
    if ($key === "under review") {
        return "badge--under-review";
    }
    return "badge--approved";
}

function getCompanyShortCode(string $companyName): string
{
    $words = preg_split("/\s+/", trim($companyName));
    $code = "";
    foreach ($words as $word) {
        if ($word !== "") {
            $code .= strtoupper(substr($word, 0, 1));
        }
        if (strlen($code) >= 3) {
            break;
        }
    }
    return $code !== "" ? $code : "JOB";
}


function appendActivity(array $activity): bool
{
    $activityFile = __DIR__ . "/../storage/activity.json";
    if (!file_exists($activityFile)) {
        file_put_contents($activityFile, "[]", LOCK_EX);
    }

    $contents = file_get_contents($activityFile);
    $activities = $contents === false ? [] : json_decode($contents, true);
    if (!is_array($activities)) {
        $activities = [];
    }

    $activities[] = $activity;
    $json = json_encode($activities, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    return $json !== false && file_put_contents($activityFile, $json, LOCK_EX) !== false;
}


function validateUploadedFile(?array $file, array $allowedTypes, string &$extension): string
{
    $extension = "";
    if ($file === null) {
        return "";
    }
    if (is_array($file["error"] ?? null)) {
        return "Invalid file upload";
    }
    if (($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return "";
    }
    if (($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return "The file could not be uploaded";
    }

    $temporaryPath = $file["tmp_name"] ?? "";
    if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath)) {
        return "Invalid file upload";
    }

    $fileSize = filesize($temporaryPath);
    if ($fileSize === false || $fileSize > 5 * 1024 * 1024) {
        return "The file must be no larger than 5 MB";
    }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($temporaryPath);
    if (!is_string($mimeType) || !isset($allowedTypes[$mimeType])) {
        return "Unsupported file type";
    }

    $extension = $allowedTypes[$mimeType];
    return "";
}

function saveUploadedFile(array $file, string $extension, string &$error): ?string
{
    $uploadDirectory = __DIR__ . "/../storage/uploads";
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0750, true) && !is_dir($uploadDirectory)) {
        $error = "Unable to prepare the upload folder";
        return null;
    }

    $fileName = bin2hex(random_bytes(16)) . "." . $extension;
    if (move_uploaded_file($file["tmp_name"], $uploadDirectory . "/" . $fileName)) {
        return "storage/uploads/" . $fileName;
    }

    $error = "Unable to save the uploaded file";
    return null;
}
