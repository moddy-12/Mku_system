<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../auth/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Get student department
$student = $conn->query("SELECT * FROM students WHERE id='$student_id'")->fetch_assoc();
$department_id = $student['department_id'];

// Fetch courses for the department
$courses = $conn->query("SELECT * FROM courses WHERE department_id='$department_id'");
?>

<h2>Available Courses</h2>
<table border="1" cellpadding="10">
<tr>
    <th>Course Name</th>
</tr>
<?php while($row = $courses->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['name']; ?></td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="dashboard.php">Back</a>