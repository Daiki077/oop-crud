<?php
require_once 'Database.php';

class Student extends Database {
    public function __construct() {
        parent::__construct('students');
    }

    public function getStudentsByCourse($course) {
        $sql = "SELECT * FROM {$this->table} WHERE course = :course ORDER BY full_name ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':course', $course);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function validateStudentData($data) {
        $errors = [];
        
        if (empty($data['full_name'])) {
            $errors[] = "Full name is required";
        }
        
        if (empty($data['email'])) {
            $errors[] = "Email is required";
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }
        
        if (empty($data['course'])) {
            $errors[] = "Course is required";
        }
        
        return $errors;
    }
}
?>
