<?php
session_start();
include("../config/db.php");

// Check login
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'finance'){
    header("Location: ../auth/login.php");
    exit();
}

// Handle fee status update
if(isset($_POST['update_fee'])){
    $student_id = $_POST['student_id'];
    $new_status = $_POST['fee_status'];

    $conn->query("UPDATE students SET fee_status='$new_status' WHERE id='$student_id'");
    $success = "Fee status updated successfully!";
}

// Fetch all students
$students = $conn->query("SELECT s.*, d.name AS dept_name FROM students s
                          LEFT JOIN departments d ON s.department_id = d.id
                          ORDER BY s.id DESC");
?>

<?php include("../includes/header.php"); ?>

<style>
.dashboard-main {
    background: #f8fafc;
    min-height: 80vh;
    padding: 2.5rem 0;
}

.dashboard-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 2px 14px rgba(15, 23, 42, 0.06);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.dashboard-card h2 {
    margin-bottom: 0.4rem;
    color: #1e293b;
    font-weight: 700;
}

.dashboard-card p {
    color: #475569;
    margin-bottom: 1.15rem;
}

.table-responsive {
    overflow-x: auto;
}

.table-custom {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
}

.table-custom th,
.table-custom td {
    border: 1px solid #e2e8f0;
    padding: 0.7rem 0.8rem;
    text-align: left;
}

.table-custom th {
    background: #f1f5f9;
    color: #1e293b;
    font-weight: 700;
}

.table-custom tbody tr:nth-child(even) {
    background: #f8fafc;
}

.table-custom tbody tr:hover {
    background: #e2e8f0;
}

.status-paid { color: #065f46; font-weight: 700; }
.status-pending { color: #92400e; font-weight: 700; }

.update-form {
    display: flex;
    gap: 0.4rem;
    align-items: center;
}

.update-form select {
    padding: 0.35rem 0.5rem;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
}

.update-form button {
    background: #0f172a;
    border: none;
    color: #ffffff;
    padding: 0.35rem 0.55rem;
    border-radius: 6px;
    cursor: pointer;
}

.update-form button:hover {
    background: #1e293b;
}

.alert-success-card {
    border: 1px solid #86efac;
    background: #ecfdf5;
    color: #164e63;
    border-radius: 10px;
    padding: 0.8rem 1rem;
    margin-bottom: 1rem;
}

.logout-btn a {
    display: inline-block;
    background: #ef4444;
    color: #ffffff;
    padding: 0.55rem 0.85rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
}

.logout-btn a:hover {
    background: #dc2626;
}
</style>

<div class="container-fluid dashboard-main">
    <div class="container">
        <div class="dashboard-card">
            <h2><i class="fas fa-wallet"></i> Finance Dashboard</h2>
            <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></p>

            <?php if(isset($success)): ?>
                <div class="alert-success-card">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <h4>Student Fee Management</h4>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Dept</th>
                            <th>Status</th>
                            <th>Fee Status</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $students->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['dept_name'] ?? 'N/A'); ?></td>
                            <td><?php echo ucfirst(htmlspecialchars($row['status'])); ?></td>
                            <td class="status-<?php echo strtolower(htmlspecialchars($row['fee_status'])); ?>"><?php echo ucfirst(htmlspecialchars($row['fee_status'])); ?></td>
                            <td>
                                <form method="POST" class="update-form">
                                    <input type="hidden" name="student_id" value="<?php echo $row['id']; ?>">
                                    <select name="fee_status">
                                        <option value="pending" <?php if($row['fee_status']=='pending') echo 'selected'; ?>>Pending</option>
                                        <option value="paid" <?php if($row['fee_status']=='paid') echo 'selected'; ?>>Paid</option>
                                    </select>
                                    <button type="submit" name="update_fee">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <h4 class="mt-4">M-Pesa Payment History</h4>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Phone</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Transaction ID</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $payments = $conn->query("
                            SELECT p.*, s.name as student_name
                            FROM payments p
                            LEFT JOIN students s ON p.student_id = s.id
                            ORDER BY p.created_at DESC
                            LIMIT 50
                        ");
                        if($payments->num_rows > 0):
                            while($payment = $payments->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo $payment['id']; ?></td>
                            <td><?php echo htmlspecialchars($payment['student_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($payment['phone_number']); ?></td>
                            <td>KES <?php echo number_format($payment['amount'], 2); ?></td>
                            <td>
                                <span class="status-<?php echo strtolower($payment['status']); ?>">
                                    <?php echo ucfirst($payment['status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($payment['transaction_id'] ?? 'N/A'); ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($payment['created_at'])); ?></td>
                        </tr>
                        <?php
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #6c757d;">No payment records found</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="logout-btn" style="margin-top: 1rem;">
                <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>