<?php
require_once 'dbconfig/Dbconfig.php';
require_once 'classess/Student.php';
require_once 'classess/Attendance.php';

$student = new Student();
$attendance = new Attendance();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_student':
                $data = [
                    'full_name' => $_POST['full_name'],
                    'email' => $_POST['email'],
                    'course' => $_POST['course']
                ];
                
                $errors = $student->validateStudentData($data);
                if (empty($errors)) {
                    if ($student->create($data)) {
                        header('Location: students.php?message=Student added successfully!');
                        exit;
                    } else {
                        header('Location: students.php?error=Error adding student.');
                        exit;
                    }
                } else {
                    header('Location: students.php?error=' . urlencode(implode("<br>", $errors)));
                    exit;
                }
                break;
                
            case 'update_student':
                $data = [
                    'full_name' => $_POST['full_name'],
                    'email' => $_POST['email'],
                    'course' => $_POST['course']
                ];
                
                $errors = $student->validateStudentData($data);
                if (empty($errors)) {
                    if ($student->update($_POST['id'], $data)) {
                        header('Location: students.php?message=Student updated successfully!');
                        exit;
                    } else {
                        header('Location: students.php?error=Error updating student.');
                        exit;
                    }
                } else {
                    header('Location: students.php?error=' . urlencode(implode("<br>", $errors)));
                    exit;
                }
                break;

            case 'create_attendance':
                $data = [
                    'full_name' => $_POST['full_name'],
                    'email' => $_POST['email'],
                    'status' => $_POST['status']
                ];
                
                $errors = $attendance->validateAttendanceData($data);
                if (empty($errors)) {
                    if ($attendance->create($data)) {
                        header('Location: attendance.php?message=Attendance record added successfully!');
                        exit;
                    } else {
                        header('Location: attendance.php?error=Error adding attendance record.');
                        exit;
                    }
                } else {
                    header('Location: attendance.php?error=' . urlencode(implode("<br>", $errors)));
                    exit;
                }
                break;
                
            case 'update_attendance':
                $data = [
                    'full_name' => $_POST['full_name'],
                    'email' => $_POST['email'],
                    'status' => $_POST['status']
                ];
                
                $errors = $attendance->validateAttendanceData($data);
                if (empty($errors)) {
                    if ($attendance->update($_POST['id'], $data)) {
                        header('Location: attendance.php?message=Attendance record updated successfully!');
                        exit;
                    } else {
                        header('Location: attendance.php?error=Error updating attendance record.');
                        exit;
                    }
                } else {
                    header('Location: attendance.php?error=' . urlencode(implode("<br>", $errors)));
                    exit;
                }
                break;
        }
    }
}

if (isset($_GET['delete_student'])) {
    $id = $_GET['delete_student'];
    if ($student->delete($id)) {
        header('Location: students.php?message=Student deleted successfully!');
    } else {
        header('Location: students.php?error=Error deleting student.');
    }
    exit;
}

if (isset($_GET['delete_attendance'])) {
    $id = $_GET['delete_attendance'];
    if ($attendance->delete($id)) {
        header('Location: attendance.php?message=Attendance record deleted successfully!');
    } else {
        header('Location: attendance.php?error=Error deleting attendance record.');
    }
    exit;
}

header('Location: students.php');
exit;
?>
