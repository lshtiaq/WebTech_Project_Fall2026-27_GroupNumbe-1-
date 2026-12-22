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
}







?>