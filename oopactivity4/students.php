<?php
require_once 'dbconfig/Dbconfig.php';
require_once 'classess/Student.php';

$student = new Student();

$message = isset($_GET['message']) ? $_GET['message'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

$students = $student->read();

$editStudent = null;
if (isset($_GET['edit'])) {
    $editStudent = $student->readById($_GET['edit']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 30px; }
        .nav { background: #333; padding: 15px; border-radius: 5px; margin-bottom: 30px; }
        .nav a { color: white; text-decoration: none; margin: 0 15px; padding: 8px 15px; border-radius: 3px; }
        .nav a:hover { background: #555; }
        .nav a.active { background: #007bff; }
        .btn { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 3px; display: inline-block; margin: 5px; border: none; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #1e7e34; }
        .btn-warning { background: #ffc107; color: #000; }
        .btn-warning:hover { background: #e0a800; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .table { width: 100%; border-collapse: collapse; background: white; border-radius: 5px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .table th { background: #f8f9fa; font-weight: bold; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .modal { display: none; position: fixed; z-index: 1; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.4); }
        .modal-content { background-color: white; margin: 15% auto; padding: 20px; border-radius: 5px; width: 80%; max-width: 500px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 3px; box-sizing: border-box; }
        .modal-footer { text-align: right; margin-top: 20px; }
        .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close:hover { color: #000; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Student Management System</h1>
        </div>

        <div class="nav">
            <a href="students.php" class="active">Students</a>
            <a href="attendance.php">Attendance</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div style="text-align: right; margin-bottom: 20px;">
            <button class="btn" onclick="document.getElementById('addModal').style.display='block'">Add New Student</button>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($students): ?>
                    <?php foreach ($students as $student_data): ?>
                        <tr>
                            <td><?php echo $student_data['id']; ?></td>
                            <td><?php echo htmlspecialchars($student_data['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($student_data['email']); ?></td>
                            <td><?php echo htmlspecialchars($student_data['course']); ?></td>
                            <td>
                                <a href="?edit=<?php echo $student_data['id']; ?>" class="btn btn-warning">Edit</a>
                                <a href="handleforms.php?delete_student=<?php echo $student_data['id']; ?>" class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align: center;">No students found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
            <h2>Add New Student</h2>
            <form method="POST" action="handleforms.php">
                <input type="hidden" name="action" value="create_student">
                <div class="form-group">
                    <label>Full Name:</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Course:</label>
                    <select name="course" required>
                        <option value="">Select Course</option>
                        <option value="BS Computer Science">BS Computer Science</option>
                        <option value="BS Information Technology">BS Information Technology</option>
                        <option value="BS Information Systems">BS Information Systems</option>
                        <option value="BS Computer Engineering">BS Computer Engineering</option>
                        <option value="BS Software Engineering">BS Software Engineering</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="document.getElementById('addModal').style.display='none'">Cancel</button>
                    <button type="submit" class="btn btn-success">Add Student</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($editStudent): ?>
    <div id="editModal" class="modal" style="display: block;">
        <div class="modal-content">
            <span class="close" onclick="window.location.href='students.php'">&times;</span>
            <h2>Edit Student</h2>
            <form method="POST" action="handleforms.php">
                <input type="hidden" name="action" value="update_student">
                <input type="hidden" name="id" value="<?php echo $editStudent['id']; ?>">
                <div class="form-group">
                    <label>Full Name:</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($editStudent['full_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($editStudent['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Course:</label>
                    <select name="course" required>
                        <option value="">Select Course</option>
                        <option value="BS Computer Science" <?php echo ($editStudent['course'] == 'BS Computer Science') ? 'selected' : ''; ?>>BS Computer Science</option>
                        <option value="BS Information Technology" <?php echo ($editStudent['course'] == 'BS Information Technology') ? 'selected' : ''; ?>>BS Information Technology</option>
                        <option value="BS Information Systems" <?php echo ($editStudent['course'] == 'BS Information Systems') ? 'selected' : ''; ?>>BS Information Systems</option>
                        <option value="BS Computer Engineering" <?php echo ($editStudent['course'] == 'BS Computer Engineering') ? 'selected' : ''; ?>>BS Computer Engineering</option>
                        <option value="BS Software Engineering" <?php echo ($editStudent['course'] == 'BS Software Engineering') ? 'selected' : ''; ?>>BS Software Engineering</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <a href="students.php" class="btn">Cancel</a>
                    <button type="submit" class="btn btn-success">Update Student</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script>
        window.onclick = function(event) {
            if (event.target == document.getElementById('addModal')) {
                document.getElementById('addModal').style.display = "none";
            }
        }
    </script>
</body>
</html>
