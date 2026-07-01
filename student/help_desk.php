<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../auth/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$success = '';
$error = '';

if(isset($_POST['submit'])){
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Validation
    if(empty($subject) || strlen($subject) < 5) {
        $error = "Subject must be at least 5 characters.";
    } elseif(empty($message) || strlen($message) < 10) {
        $error = "Message must be at least 10 characters.";
    } else {
        $stmt = $conn->prepare("INSERT INTO helpdesk (student_id, subject, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $student_id, $subject, $message);
        $stmt->execute();
        $success = "Your query has been submitted successfully!";
    }
}
?>

<h2>Help Desk</h2>

<?php if($success): ?>
    <div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 15px; border-left: 4px solid #28a745;">
        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
    </div>
<?php endif; ?>

<?php if($error): ?>
    <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 15px; border-left: 4px solid #dc3545;">
        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
<?php endif; ?>

<form method="POST" id="helpDeskForm">
    <div style="margin-bottom: 15px;">
        <label>Subject:</label><br>
        <input type="text" name="subject" class="form-control" data-validate="Subject" data-type="text" placeholder="Brief description of your issue" required style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 100%;" minlength="5"><br>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Message:</label><br>
        <textarea name="message" rows="5" class="form-control" data-validate="Message" placeholder="Describe your issue in detail" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 100%; font-family: Arial, sans-serif;" required minlength="10"></textarea><br>
    </div>

    <button type="submit" name="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">Submit Query</button>
</form>

<hr>

<h3>Your Previous Queries</h3>
<table border="1" cellpadding="10">
<tr>
    <th>Subject</th>
    <th>Message</th>
    <th>Status</th>
    <th>Submitted At</th>
</tr>
<?php
$queries = $conn->query("SELECT * FROM helpdesk WHERE student_id='$student_id' ORDER BY created_at DESC");
while($row = $queries->fetch_assoc()):
?>
<tr>
    <td><?php echo $row['subject']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td><?php echo ucfirst($row['status']); ?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>