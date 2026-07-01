<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'hod' && $_SESSION['role'] != 'superadmin')){
    header("Location: ../auth/login.php");
    exit();
}

$role = $_SESSION['role'];
$dept_id = $_SESSION['department_id'];

// 🔥 If HOD → only see their department students
if($role == 'hod'){
    $query = "
    SELECT students.*, departments.name AS dept_name, courses.name AS course_name
    FROM students
    LEFT JOIN departments ON students.department_id = departments.id
    LEFT JOIN courses ON students.course_id = courses.id
    WHERE students.department_id = '$dept_id'
    ";
} else {
    // Superadmin sees all
    $query = "
    SELECT students.*, departments.name AS dept_name, courses.name AS course_name
    FROM students
    LEFT JOIN departments ON students.department_id = departments.id
    LEFT JOIN courses ON students.course_id = courses.id
    ";
}

$result = $conn->query($query);
?>

<h2>Registered Students</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Department</th>
    <th>Course</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['dept_name']; ?></td>
    <td><?php echo $row['course_name']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <?php if($row['status'] == 'pending'): ?>
            <a href="update_status.php?id=<?php echo $row['id']; ?>&action=approve">Approve</a> |
            <a href="update_status.php?id=<?php echo $row['id']; ?>&action=reject">Reject</a>
        <?php else: ?>
            Done
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="dashboard.php">Back</a>