<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "placement_hub";
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("Database Connection Failed" . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }


    public function userExist($email, $alumniId)
    {
        $sql = "SELECT id FROM alumni_users WHERE email = ? OR alumni_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $email, $alumniId);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function emailExistForOther($email, $excludeId)
    {
        $sql = "SELECT id FROM alumni_users WHERE email = ? AND id <> ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $email, $excludeId);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function alumniIdExistForOther($alumniId, $excludeId)
    {
        $sql = "SELECT id FROM alumni_users WHERE alumni_id = ? AND id <> ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $alumniId, $excludeId);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function createUser(
        $fullName,
        $email,
        $phone,
        $birthDate,
        $alumniId,
        $department,
        $degree,
        $graduationYear,
        $employmentStatus,
        $jobTitle,
        $companyName,
        $linkedinUrl,
        $password
    ) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO alumni_users (full_name, email, phone, birth_date, alumni_id, department, degree, graduation_year, employment_status, job_title, company_name, linkedin_url, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sssssssisssss",
            $fullName,
            $email,
            $phone,
            $birthDate,
            $alumniId,
            $department,
            $degree,
            $graduationYear,
            $employmentStatus,
            $jobTitle,
            $companyName,
            $linkedinUrl,
            $hashedPassword
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($email, $password)
    {
        $sql = "SELECT id, full_name, email, employment_status, job_title, profile_image, password FROM alumni_users WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($user && password_verify($password, $user["password"])) {
            return $user;
        }
        return null;
    }

    public function getAlumniById($id)
    {
        $sql = "SELECT id, full_name, email, phone, birth_date, alumni_id, department, degree, graduation_year, cgpa, employment_status, job_title, company_name, industry, location, professional_bio, skills, linkedin_url, website, profile_image, password FROM alumni_users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $user;
    }

    public function updateAlumniProfile(
        $id,
        $fullName,
        $email,
        $phone,
        $linkedinUrl,
        $alumniId,
        $department,
        $graduationYear,
        $cgpa,
        $employmentStatus,
        $jobTitle,
        $companyName,
        $location,
        $professionalBio,
        $skills,
        $website,
        $profileImage
    ) {
        $sql = "UPDATE alumni_users SET full_name = ?, email = ?, phone = ?, linkedin_url = ?, alumni_id = ?, department = ?, graduation_year = ?, cgpa = ?, employment_status = ?, job_title = ?, company_name = ?, location = ?, professional_bio = ?, skills = ?, website = ?, profile_image = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssssisssssssssi",
            $fullName,
            $email,
            $phone,
            $linkedinUrl,
            $alumniId,
            $department,
            $graduationYear,
            $cgpa,
            $employmentStatus,
            $jobTitle,
            $companyName,
            $location,
            $professionalBio,
            $skills,
            $website,
            $profileImage,
            $id
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function updateAlumniPassword($id, $newPassword)
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE alumni_users SET password = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $hashedPassword, $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }


    public function getAlumniList($search = "", $department = "", $graduationYear = "", $industry = "")
    {
        $sql = "SELECT id, full_name, department, graduation_year, job_title, company_name, industry, location, skills, profile_image FROM alumni_users WHERE 1=1";
        $types = "";
        $params = [];

        if ($search !== "") {
            $sql .= " AND (full_name LIKE ? OR job_title LIKE ? OR company_name LIKE ?)";
            $like = "%" . $search . "%";
            $types .= "sss";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ($department !== "") {
            $sql .= " AND department = ?";
            $types .= "s";
            $params[] = $department;
        }
        if ($graduationYear !== "") {
            $sql .= " AND graduation_year = ?";
            $types .= "i";
            $params[] = (int)$graduationYear;
        }
        if ($industry !== "") {
            $sql .= " AND industry = ?";
            $types .= "s";
            $params[] = $industry;
        }

        $sql .= " ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return [];
        }
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }


    public function getStudentList($search = "", $name = "", $studentId = "", $department = "", $skill = "")
    {
        $sql = "SELECT id, student_id, name, email, phone, department, cgpa, graduation_yr, skills, linkedin, bio FROM students WHERE 1=1";
        $types = "";
        $params = [];

        if ($search !== "") {
            $sql .= " AND (name LIKE ? OR student_id LIKE ?)";
            $like = "%" . $search . "%";
            $types .= "ss";
            $params[] = $like;
            $params[] = $like;
        }
        if ($name !== "") {
            $sql .= " AND name LIKE ?";
            $types .= "s";
            $params[] = "%" . $name . "%";
        }
        if ($studentId !== "") {
            $sql .= " AND student_id LIKE ?";
            $types .= "s";
            $params[] = "%" . $studentId . "%";
        }
        if ($department !== "") {
            $sql .= " AND department = ?";
            $types .= "s";
            $params[] = $department;
        }
        if ($skill !== "") {
            $sql .= " AND skills LIKE ?";
            $types .= "s";
            $params[] = "%" . $skill . "%";
        }

        $sql .= " ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return [];
        }
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getStudentById($id)
    {
        $sql = "SELECT id, student_id, name, email, phone, department, cgpa, graduation_yr, skills, linkedin, bio FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $student;
    }

    public function getFirstStudent()
    {
        $sql = "SELECT id, student_id, name, email, phone, department, cgpa, graduation_yr, skills, linkedin, bio FROM students ORDER BY id ASC LIMIT 1";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_assoc() : null;
    }

    public function countStudents()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM students");
        $row = $result ? $result->fetch_assoc() : null;
        return $row ? (int)$row["total"] : 0;
    }


    public function getPublicJobs($title = "", $company = "", $location = "", $jobType = "", $industry = "")
    {
        $sql = "SELECT * FROM jobs WHERE status = 'Approved'";
        $types = "";
        $params = [];

        if ($title !== "") {
            $sql .= " AND job_title LIKE ?";
            $types .= "s";
            $params[] = "%" . $title . "%";
        }
        if ($company !== "") {
            $sql .= " AND company_name LIKE ?";
            $types .= "s";
            $params[] = "%" . $company . "%";
        }
        if ($location !== "") {
            $sql .= " AND (work_location LIKE ? OR work_mode LIKE ?)";
            $like = "%" . $location . "%";
            $types .= "ss";
            $params[] = $like;
            $params[] = $like;
        }
        if ($jobType !== "") {
            $sql .= " AND job_type = ?";
            $types .= "s";
            $params[] = $jobType;
        }
        if ($industry !== "") {
            $sql .= " AND industry = ?";
            $types .= "s";
            $params[] = $industry;
        }

        $sql .= " ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getJobById($id)
    {
        $sql = "SELECT * FROM jobs WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $job = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $job;
    }

    public function getFirstJob()
    {
        $result = $this->conn->query("SELECT * FROM jobs ORDER BY id ASC LIMIT 1");
        return $result ? $result->fetch_assoc() : null;
    }

    public function getJobsByAlumni($alumniUserId, $status = "")
    {
        $sql = "SELECT * FROM jobs WHERE posted_by_alumni_id = ?";
        $types = "i";
        $params = [$alumniUserId];

        if ($status !== "") {
            $sql .= " AND status = ?";
            $types .= "s";
            $params[] = $status;
        }

        $sql .= " ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function createJob($data)
    {
        $sql = "INSERT INTO jobs (posted_by_alumni_id, company_name, company_short_code, company_logo_class, company_logo_path, company_website, company_email, company_address, industry, job_title, job_category, job_type, work_location, work_mode, vacancies, salary_range, experience_level, application_deadline, job_description, responsibilities, educational_requirements, required_skills, additional_requirements, application_email, cv_submission_option, external_application_url, status, posted_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "isssssssssssssisssssssssssss",
            $data["posted_by_alumni_id"],
            $data["company_name"],
            $data["company_short_code"],
            $data["company_logo_class"],
            $data["company_logo_path"],
            $data["company_website"],
            $data["company_email"],
            $data["company_address"],
            $data["industry"],
            $data["job_title"],
            $data["job_category"],
            $data["job_type"],
            $data["work_location"],
            $data["work_mode"],
            $data["vacancies"],
            $data["salary_range"],
            $data["experience_level"],
            $data["application_deadline"],
            $data["job_description"],
            $data["responsibilities"],
            $data["educational_requirements"],
            $data["required_skills"],
            $data["additional_requirements"],
            $data["application_email"],
            $data["cv_submission_option"],
            $data["external_application_url"],
            $data["status"],
            $data["posted_date"]
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function updateJob($jobId, $alumniUserId, $data)
    {
        $sql = "UPDATE jobs SET company_name = ?, company_short_code = ?, company_logo_path = ?, company_website = ?, company_email = ?, company_address = ?, industry = ?, job_title = ?, job_category = ?, job_type = ?, work_location = ?, work_mode = ?, vacancies = ?, salary_range = ?, experience_level = ?, application_deadline = ?, job_description = ?, responsibilities = ?, educational_requirements = ?, required_skills = ?, additional_requirements = ?, application_email = ?, cv_submission_option = ?, external_application_url = ?, status = ? WHERE id = ? AND posted_by_alumni_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssssssssssissssssssssssii",
            $data["company_name"],
            $data["company_short_code"],
            $data["company_logo_path"],
            $data["company_website"],
            $data["company_email"],
            $data["company_address"],
            $data["industry"],
            $data["job_title"],
            $data["job_category"],
            $data["job_type"],
            $data["work_location"],
            $data["work_mode"],
            $data["vacancies"],
            $data["salary_range"],
            $data["experience_level"],
            $data["application_deadline"],
            $data["job_description"],
            $data["responsibilities"],
            $data["educational_requirements"],
            $data["required_skills"],
            $data["additional_requirements"],
            $data["application_email"],
            $data["cv_submission_option"],
            $data["external_application_url"],
            $data["status"],
            $jobId,
            $alumniUserId
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function countActiveJobs()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM jobs WHERE status = 'Approved'");
        $row = $result ? $result->fetch_assoc() : null;
        return $row ? (int)$row["total"] : 0;
    }


    public function createApplication($jobId, $alumniUserId, $applicantName, $appliedPosition, $email, $phone, $cvPath, $coverLetter, $portfolioUrl)
    {
        $appliedAt = date("Y-m-d");
        $status = "Under Review";
        $sql = "INSERT INTO job_applications (job_id, alumni_user_id, applicant_name, applied_position, email, phone, cv_path, cover_letter, portfolio_url, status, applied_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "iisssssssss",
            $jobId,
            $alumniUserId,
            $applicantName,
            $appliedPosition,
            $email,
            $phone,
            $cvPath,
            $coverLetter,
            $portfolioUrl,
            $status,
            $appliedAt
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getApplicationsByAlumni($alumniUserId)
    {
        $sql = "SELECT a.id, a.job_id, a.applied_position, a.applied_at, a.status, j.company_name FROM job_applications a LEFT JOIN jobs j ON a.job_id = j.id WHERE a.alumni_user_id = ? ORDER BY a.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $alumniUserId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function countApplicationsByAlumni($alumniUserId)
    {
        $sql = "SELECT COUNT(*) AS total FROM job_applications WHERE alumni_user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $alumniUserId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? (int)$row["total"] : 0;
    }


    public function getCompanies()
    {
        $result = $this->conn->query("SELECT * FROM companies ORDER BY id ASC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getNotificationsByAlumni($alumniUserId, $limit = 20)
    {
        $sql = "SELECT * FROM notifications WHERE alumni_user_id = ? ORDER BY id DESC LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $alumniUserId, $limit);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function addNotification($alumniUserId, $title, $description, $badgeLabel = "Today", $badgeClass = "badge--approved", $timeLabel = "Just now")
    {
        $sql = "INSERT INTO notifications (alumni_user_id, title, description, badge_label, badge_class, time_label) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isssss", $alumniUserId, $title, $description, $badgeLabel, $badgeClass, $timeLabel);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
}
