<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'hod' && $_SESSION['role'] != 'superadmin')){
    header("Location: ../auth/login.php");
    exit();
}

$query = "
SELECT helpdesk.*, students.name AS student_name
FROM helpdesk
LEFT JOIN students ON helpdesk.student_id = students.id
ORDER BY helpdesk.id DESC
";

$result = $conn->query($query);
?>

<h2>Help Desk Messages</h2>

<?php while($row = $result->fetch_assoc()): ?>
    <p><strong><?php echo $row['student_name']; ?>:</strong> <?php echo $row['message']; ?></p>

    <form method="POST" action="reply.php">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <textarea name="reply" placeholder="Type reply..." required></textarea><br>
        <button type="submit" name="send">Reply</button>
    </form>

    <hr>
<?php endwhile; ?>

<a href="dashboard.php">Back</a>