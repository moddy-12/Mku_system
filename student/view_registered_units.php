<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../auth/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Fetch registered courses
$result = $conn->query("
    SELECT courses.name 
    FROM student_courses
    JOIN courses ON student_courses.course_id = courses.id
    WHERE student_courses.student_id='$student_id'
");
?>

<h2>Your Registered Units</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Course Name</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['name']; ?></td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="dashboard.php">Back</a>