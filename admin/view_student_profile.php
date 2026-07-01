<?php
session_start();
include("../config/db.php");

// Check if user is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];

// Get student ID from URL
$student_id = isset($_GET['id']) ? intval($_GET['id']) : null;

if(!$student_id) {
    header("Location: view_students.php");
    exit();
}

// Get student information
$student = $conn->query("SELECT s.*, d.name AS dept_name 
                         FROM students s 
                         LEFT JOIN departments d ON s.department_id = d.id
                         WHERE s.id = '$student_id' AND s.role = 'student'")->fetch_assoc();

if(!$student) {
    header("Location: view_students.php");
    exit();
}

// Handle status update
$update_message = '';
if(isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    if($conn->query("UPDATE students SET status='$new_status' WHERE id='$student_id'")) {
        $update_message = "Student status updated successfully!";
        $student['status'] = $new_status;
    }
}

// Get student's registered courses
$courses = $conn->query("SELECT c.id, c.name, c.code FROM student_courses sc 
                         JOIN courses c ON sc.course_id = c.id 
                         WHERE sc.student_id = '$student_id'");

// Get payment history
$payments = $conn->query("SELECT * FROM payments WHERE student_id = '$student_id' ORDER BY created_at DESC");

?>

<?php include("../includes/header.php"); ?>

<style>
    .admin-view-container {
        background: #f8fafc;
        min-height: 100vh;
        padding: 3rem 0;
    }

    .admin-view-header {
        background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
    }

    .admin-view-header h2 {
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
        font-weight: 700;
    }

    .info-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #0d6efd;
    }

    .info-card h4 {
        color: #0d6efd;
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .info-grid.full {
        grid-template-columns: 1fr;
    }

    .info-item {
        padding-bottom: 1rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 600;
        color: #0d6efd;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .info-value {
        color: #1e293b;
        font-size: 1rem;
        font-weight: 500;
    }

    .status-badge {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .status-approved {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-pending {
        background: #fff3cd;
        color: #664d03;
    }

    .status-paid {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-unpaid {
        background: #f8d7da;
        color: #842029;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #0d6efd;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 1rem;
    }

    .btn-update {
        background: #0d6efd;
        color: white;
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-update:hover {
        background: #0b5ed7;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .table-custom {
        width: 100%;
        border-collapse: collapse;
    }

    .table-custom th {
        background: #f1f5f9;
        color: #1e293b;
        font-weight: 700;
        padding: 1rem;
        border-bottom: 2px solid #e2e8f0;
        text-align: left;
    }

    .table-custom td {
        padding: 0.8rem 1rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .back-btn {
        background: #0d6efd;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        transition: all 0.3s;
        margin-bottom: 2rem;
    }

    .back-btn:hover {
        background: #0b5ed7;
    }

    .alert-message {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        background: #d1e7dd;
        color: #0f5132;
        border: 1px solid #badbcc;
    }

    [data-theme="dark"] .admin-view-container {
        background: #1a1a2e;
    }

    [data-theme="dark"] .info-card {
        background: #252d42;
        border-left-color: #667eea;
    }

    [data-theme="dark"] .info-card h4 {
        color: #667eea;
    }

    [data-theme="dark"] .info-value {
        color: #e8e8e8;
    }

    [data-theme="dark"] .form-control {
        background: #1f2937;
        color: #e8e8e8;
        border-color: #3f4655;
    }

    [data-theme="dark"] .table-custom th {
        background: #1a1a2e;
        color: #e8e8e8;
    }
</style>

<div class="container admin-view-container">
    <div class="container">
        <a href="view_students.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Students List
        </a>

        <div class="admin-view-header">
            <h2><i class="fas fa-user-check"></i> Student Profile - Admin View</h2>
            <p>Student: <?php echo htmlspecialchars($student['name']); ?> | ID: STD-<?php echo str_pad($student['id'], 5, '0', STR_PAD_LEFT); ?></p>
        </div>

        <?php if($update_message): ?>
            <div class="alert-message">
                <i class="fas fa-check-circle"></i> <?php echo $update_message; ?>
            </div>
        <?php endif; ?>

        <!-- Personal Information -->
        <div class="info-card">
            <h4><i class="fas fa-id-card"></i> Personal Information</h4>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Full Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['name']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email Address</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['email']); ?></div>
                </div>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Phone Number</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['phone_number'] ?? 'Not provided'); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Date Registered</div>
                    <div class="info-value"><?php echo date('F d, Y', strtotime($student['created_at'] ?? date('Y-m-d'))); ?></div>
                </div>
            </div>
        </div>

        <!-- Status Update Card -->
        <div class="info-card">
            <h4><i class="fas fa-edit"></i> Update Student Status</h4>
            <form method="POST">
                <div class="info-grid">
                    <div class="form-group">
                        <label>Account Status</label>
                        <select name="status" class="form-control">
                            <option value="pending" <?php echo $student['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo $student['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                            <option value="rejected" <?php echo $student['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                    <div class="form-group" style="display: flex; align-items: flex-end;">
                        <button type="submit" class="btn-update" style="width: 100%;">
                            <i class="fas fa-save"></i> Update Status
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Academic Information -->
        <div class="info-card">
            <h4><i class="fas fa-graduation-cap"></i> Academic Information</h4>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Department</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['dept_name']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="status-badge status-<?php echo strtolower($student['status']); ?>">
                            <?php echo ucfirst($student['status']); ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Fee Status</div>
                    <div class="info-value">
                        <span class="status-badge status-<?php echo strtolower($student['fee_status']); ?>">
                            <?php echo ucfirst($student['fee_status']); ?>
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Fee Amount</div>
                    <div class="info-value">KES <?php echo number_format($student['fee_amount'] ?? 50000, 2); ?></div>
                </div>
            </div>
        </div>

        <!-- Registered Courses -->
        <div class="info-card">
            <h4><i class="fas fa-book"></i> Registered Courses</h4>
            <?php if($courses->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($course = $courses->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($course['code'] ?? 'N/A'); ?></strong></td>
                                <td><?php echo htmlspecialchars($course['name']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: #6c757d; text-align: center; padding: 2rem;">
                    No courses registered
                </p>
            <?php endif; ?>
        </div>

        <!-- Health Information -->
        <div class="info-card">
            <h4><i class="fas fa-heartbeat"></i> Health Information</h4>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Blood Type</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['blood_type'] ?? 'Not provided'); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Allergies</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['allergies'] ?? 'None reported'); ?></div>
                </div>
            </div>
            <div class="info-grid full">
                <div class="info-item">
                    <div class="info-label">Medical Conditions</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['medical_conditions'] ?? 'None reported'); ?></div>
                </div>
            </div>
        </div>

        <!-- Guardian Information -->
        <div class="info-card">
            <h4><i class="fas fa-family"></i> Guardian Information</h4>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Guardian Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['guardian_name'] ?? 'Not provided'); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Guardian Phone</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['guardian_phone'] ?? 'Not provided'); ?></div>
                </div>
            </div>
            <div class="info-grid full">
                <div class="info-item">
                    <div class="info-label">Guardian Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['guardian_email'] ?? 'Not provided'); ?></div>
                </div>
            </div>
        </div>

        <!-- Payment History -->
        <div class="info-card">
            <h4><i class="fas fa-receipt"></i> Payment History</h4>
            <?php if($payments->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Phone Number</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($payment = $payments->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('M d, Y H:i', strtotime($payment['created_at'])); ?></td>
                                <td>KES <?php echo number_format($payment['amount'], 2); ?></td>
                                <td><?php echo htmlspecialchars($payment['phone_number']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($payment['status']); ?>">
                                        <?php echo ucfirst($payment['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: #6c757d; text-align: center; padding: 2rem;">
                    No payment records
                </p>
            <?php endif; ?>
        </div>

        <a href="view_students.php" class="back-btn" style="margin-top: 2rem;">
            <i class="fas fa-arrow-left"></i> Back to Students List
        </a>
    </div>
</div>

<?php include("../includes/footer.php"); ?>