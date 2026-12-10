<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "aiub_placement_hub";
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

    public function studentExists($studentId, $email)
    {
        $sql = "SELECT id FROM students WHERE student_id = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $studentId, $email);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function emailExistsForOtherStudent($email, $studentId)
    {
        $sql = "SELECT id FROM students WHERE email = ? AND student_id <> ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $email, $studentId);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function createStudent($studentId, $fullName, $email, $phone, $password)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO students (student_id, full_name, email, phone, password)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $studentId, $fullName, $email, $phone, $hashedPassword);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    public function loginStudent($studentId, $password)
    {
        $sql = "SELECT id, student_id, full_name, password
                FROM students WHERE student_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $studentId);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($student && password_verify($password, $student["password"])) {
            return $student;
        }

        return null;
    }

    public function getStudentById($studentId)
    {
        $sql = "SELECT student_id, full_name, email, phone, department, cgpa,
                       graduation_year, skills, linkedin, bio
                FROM students WHERE student_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $studentId);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $student;
    }

    public function updateStudentProfile($studentId, $fullName, $email, $phone,
        $department, $cgpa, $graduationYear, $skills, $linkedin, $bio)
    {
        $cgpa = ($cgpa === "") ? null : $cgpa;
        $graduationYear = ($graduationYear === "") ? null : $graduationYear;

        $sql = "UPDATE students
                SET full_name = ?, email = ?, phone = ?, department = ?,
                    cgpa = ?, graduation_year = ?, skills = ?, linkedin = ?, bio = ?
                WHERE student_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssssssss",
            $fullName,
            $email,
            $phone,
            $department,
            $cgpa,
            $graduationYear,
            $skills,
            $linkedin,
            $bio,
            $studentId
        );
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }
}
