<?php
require_once 'Database.php';

class Attendance extends Database {
    public function __construct() {
        parent::__construct('attendance');
    }

    public function getAttendanceByStatus($status) {
        $sql = "SELECT * FROM {$this->table} WHERE status = :status ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAttendanceByDate($date) {
        $sql = "SELECT * FROM {$this->table} WHERE DATE(created_at) = :date ORDER BY full_name";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':date', $date);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAttendanceByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function validateAttendanceData($data) {
        $errors = [];
        
        if (empty($data['full_name'])) {
            $errors[] = "Full name is required";
        }
        
        if (empty($data['email'])) {
            $errors[] = "Email is required";
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }
        
        if (empty($data['status'])) {
            $errors[] = "Status is required";
        } elseif (!in_array($data['status'], ['present', 'absent', 'late'])) {
            $errors[] = "Invalid status. Must be present, absent, or late";
        }
        
        return $errors;
    }
}
?>
