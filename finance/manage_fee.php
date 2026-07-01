<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'finance'){
    header("Location: ../auth/login.php");
    exit();
}

$query = "
SELECT students.*, departments.name AS dept_name
FROM students
LEFT JOIN departments ON students.department_id = departments.id
";

$result = $conn->query($query);
?>

<h2>Manage Fees</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Department</th>
    <th>Fee Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['dept_name']; ?></td>
    <td><?php echo $row['fee_status']; ?></td>
    <td>
        <?php if($row['fee_status'] == 'pending'): ?>
            <a href="update_fee.php?id=<?php echo $row['id']; ?>">Mark Paid</a>
        <?php else: ?>
            Paid
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</table>