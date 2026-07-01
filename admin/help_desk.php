<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','hod','finance'])){
    header("Location: ../auth/login.php");
    exit();
}

// Update status
if(isset($_POST['update_status'])){
    $id = $_POST['id'];
    $status = $_POST['status'];
    $conn->query("UPDATE helpdesk SET status='$status' WHERE id='$id'");
    $success = "Query status updated!";
}

// Fetch all queries
$queries = $conn->query("
    SELECT h.*, s.name AS student_name 
    FROM helpdesk h 
    JOIN students s ON h.student_id = s.id
    ORDER BY h.created_at DESC
");
?>

<h2>Help Desk Queries</h2>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

<table border="1" cellpadding="10">
<tr>
    <th>Student</th>
    <th>Subject</th>
    <th>Message</th>
    <th>Status</th>
    <th>Submitted At</th>
    <th>Action</th>
</tr>
<?php while($row = $queries->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['student_name']; ?></td>
    <td><?php echo $row['subject']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td><?php echo ucfirst($row['status']); ?></td>
    <td><?php echo $row['created_at']; ?></td>
    <td>
        <form method="POST" style="margin:0;">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <select name="status">
                <option value="pending" <?php if($row['status']=='pending') echo 'selected'; ?>>Pending</option>
                <option value="resolved" <?php if($row['status']=='resolved') echo 'selected'; ?>>Resolved</option>
            </select>
            <button type="submit" name="update_status">Update</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="../auth/logout.php">Logout</a>