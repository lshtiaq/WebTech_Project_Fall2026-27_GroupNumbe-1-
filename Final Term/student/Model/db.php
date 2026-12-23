<?php 

class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "placement_hub";
    private $conn;

    public function __construct()
    {
        $this-> conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);

        if($this->conn->connect_error)
            {
                die("Database connection failed". $this->conn->connect_error);
            }

        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if($this->conn)
            {
                $this->conn->close();
            }
    }

    public function userExist($ID)
    {
        $sql = "SELECT id FROM students WHERE student_id = ? ";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bind_param("s", $ID);
        $stmt -> execute();
        $stmt -> store_result();
        $exist = $stmt->num_rows()>0;
        $stmt -> close();
        return $exist;
    }

    public function emailExist($Email, $ExcludeID = "")
    {
        $sql = "SELECT id FROM students WHERE email = ? AND student_id != ?";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bind_param("ss", $Email, $ExcludeID);
        $stmt -> execute();
        $stmt -> store_result();
        $exist = $stmt->num_rows()>0;
        $stmt -> close();
        return $exist;
    }

    public function createUser($Name, $ID, $Email, $Phone, $Password)
    {
        $hashedPassword = password_hash($Password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO students (name, student_id, email, phone, password) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bind_param("sssss", $Name, $ID, $Email, $Phone, $hashedPassword);
        $success = $stmt -> execute();
        $stmt -> close();
        return $success;
    }

    public function loginUser($ID, $Password)
    {
        $sql = "SELECT id, student_id, name, password FROM students WHERE student_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bind_param("s", $ID);
        $stmt -> execute();
        $student = $stmt->get_result()->fetch_assoc();
        $stmt ->close();

        if($student && password_verify($Password, $student["password"]))
        {
            return $student;
        }
       return null;
    }

    public function getStudentById($ID)
    {
        $sql = "SELECT id, student_id, name, email, phone, department, cgpa, graduation_yr, skills, linkedin, bio FROM students WHERE student_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $ID);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $student;
    }

    public function updateStudent($ID, $Name, $Email, $Phone, $Department, $CGPA, $GraduationYear, $Skills, $LinkedIn, $Bio)
    {
        $sql = "UPDATE students SET name = ?, email = ?, phone = ?, department = ?, cgpa = ?, graduation_yr = ?, skills = ?, linkedin = ?, bio = ? WHERE student_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssssss", $Name, $Email, $Phone, $Department, $CGPA, $GraduationYear, $Skills, $LinkedIn, $Bio, $ID);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getAlumniList($Search = "")
    {
        if($Search != "")
            {
                $SearchPattern = "%" . $Search . "%";
                $sql = "SELECT full_name, department, degree, graduation_year, job_title, company_name, location, professional_bio, skills, linkedin_url FROM alumni_users WHERE full_name LIKE ? ORDER BY id ASC";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("s", $SearchPattern);
            }
        else
            {
                $sql = "SELECT full_name, department, degree, graduation_year, job_title, company_name, location, professional_bio, skills, linkedin_url FROM alumni_users ORDER BY id ASC";
                $stmt = $this->conn->prepare($sql);
            }

        $stmt->execute();
        $result = $stmt->get_result();
        $alumniList = array();
        while($row = $result->fetch_assoc())
            {
                $alumniList[] = $row;
            }
        $stmt->close();
        return $alumniList;
    }

    public function getAvailableJobs()
    {
        $sql = "SELECT id, company_name, company_short_code, job_title, job_category, job_type, work_location, work_mode, vacancies, salary_range, experience_level, application_deadline, job_description, required_skills, posted_date FROM jobs WHERE status = 'Approved' AND application_deadline >= CURDATE() ORDER BY posted_date DESC, id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $jobList = array();
        while($row = $result->fetch_assoc())
            {
                $jobList[] = $row;
            }
        $stmt->close();
        return $jobList;
    }

    public function getJobById($JobId)
    {
        $sql = "SELECT id, company_name, company_short_code, company_website, industry, job_title, job_category, job_type, work_location, work_mode, vacancies, salary_range, experience_level, application_deadline, job_description, responsibilities, educational_requirements, required_skills, additional_requirements, status, posted_date FROM jobs WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $JobId);
        $stmt->execute();
        $job = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $job;
    }

    public function getStudentAppliedJobIds($StudentUserId)
    {
        $sql = "SELECT job_id FROM job_applications WHERE student_user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $StudentUserId);
        $stmt->execute();
        $result = $stmt->get_result();
        $jobIds = array();
        while($row = $result->fetch_assoc())
            {
                $jobIds[] = (int)$row["job_id"];
            }
        $stmt->close();
        return $jobIds;
    }

    public function studentHasApplied($JobId, $StudentUserId)
    {
        $sql = "SELECT id FROM job_applications WHERE job_id = ? AND student_user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $JobId, $StudentUserId);
        $stmt->execute();
        $stmt->store_result();
        $hasApplied = $stmt->num_rows() > 0;
        $stmt->close();
        return $hasApplied;
    }

    public function createStudentApplication($JobId, $StudentUserId, $ApplicantName, $AppliedPosition, $Email, $Phone, $CvPath, $CoverLetter, $PortfolioURL)
    {
        $Status = "Under Review";
        $AppliedAt = date("Y-m-d");
        $sql = "INSERT INTO job_applications (job_id, alumni_user_id, student_user_id, applicant_name, applied_position, email, phone, cv_path, cover_letter, portfolio_url, status, applied_at) VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iisssssssss", $JobId, $StudentUserId, $ApplicantName, $AppliedPosition, $Email, $Phone, $CvPath, $CoverLetter, $PortfolioURL, $Status, $AppliedAt);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function countAvailableJobs()
    {
        $sql = "SELECT COUNT(*) AS total FROM jobs WHERE status = 'Approved' AND application_deadline >= CURDATE()";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return (int)($row["total"] ?? 0);
    }

    public function countAlumni()
    {
        $sql = "SELECT COUNT(*) AS total FROM alumni_users";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return (int)($row["total"] ?? 0);
    }

    public function countStudentApplications($StudentUserId)
    {
        $sql = "SELECT COUNT(*) AS total FROM job_applications WHERE student_user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $StudentUserId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return (int)($row["total"] ?? 0);
    }

    public function getLatestJobs($Limit)
    {
        $sql = "SELECT id, company_name, job_title, work_location FROM jobs WHERE status = 'Approved' AND application_deadline >= CURDATE() ORDER BY posted_date DESC, id DESC LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $Limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $jobList = array();
        while($row = $result->fetch_assoc())
            {
                $jobList[] = $row;
            }
        $stmt->close();
        return $jobList;
    }
}







?>