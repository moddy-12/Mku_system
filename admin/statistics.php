<?php
session_start();
include("../config/db.php");

// Check if user is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

// Get statistics
$total_students = $conn->query("SELECT COUNT(*) as count FROM students WHERE role='student'")->fetch_assoc()['count'];
$pending_registrations = $conn->query("SELECT COUNT(*) as count FROM students WHERE role='student' AND status='pending'")->fetch_assoc()['count'];
$approved_students = $conn->query("SELECT COUNT(*) as count FROM students WHERE role='student' AND status='approved'")->fetch_assoc()['count'];
$paid_fees = $conn->query("SELECT COUNT(*) as count FROM students WHERE role='student' AND fee_status='paid'")->fetch_assoc()['count'];
$unpaid_fees = $conn->query("SELECT COUNT(*) as count FROM students WHERE role='student' AND fee_status='pending'")->fetch_assoc()['count'];

// Get payment stats
$total_payments = $conn->query("SELECT COUNT(*) as count FROM payments")->fetch_assoc()['count'];
$completed_payments = $conn->query("SELECT COUNT(*) as count FROM payments WHERE status='completed'")->fetch_assoc()['count'];
$failed_payments = $conn->query("SELECT COUNT(*) as count FROM payments WHERE status='failed'")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(amount) as total FROM payments WHERE status='completed'")->fetch_assoc()['total'] ?? 0;

// Get departments stats
$total_departments = $conn->query("SELECT COUNT(*) as count FROM departments")->fetch_assoc()['count'];
$total_courses = $conn->query("SELECT COUNT(*) as count FROM courses")->fetch_assoc()['count'];

// Get recent registrations
$recent_students = $conn->query("SELECT id, name, email, status, created_at FROM students WHERE role='student' ORDER BY created_at DESC LIMIT 10");

// Get course registration stats
$course_enrollments = $conn->query("SELECT c.name, COUNT(sc.student_id) as enrollments FROM courses c LEFT JOIN student_courses sc ON c.id = sc.course_id GROUP BY c.id ORDER BY enrollments DESC LIMIT 10");

?>

<?php include("../includes/header.php"); ?>

<style>
    .dashboard-main {
        background: #f8fafc;
        min-height: 100vh;
        padding: 2.5rem 0;
    }

    .stat-box {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #0d6efd;
    }

    .stat-box.green { border-left-color: #198754; }
    .stat-box.red { border-left-color: #dc3545; }
    .stat-box.orange { border-left-color: #ffc107; }
    .stat-box.purple { border-left-color: #6f42c1; }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #0d6efd;
        margin-bottom: 0.5rem;
    }

    .stat-box.green .stat-number { color: #198754; }
    .stat-box.red .stat-number { color: #dc3545; }
    .stat-box.orange .stat-number { color: #ffc107; }
    .stat-box.purple .stat-number { color: #6f42c1; }

    .stat-label {
        color: #6c757d;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .chart-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .chart-section h5 {
        color: #0d6efd;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }

    .table-responsive {
        max-height: 400px;
        overflow-y: auto;
    }

    .table-custom {
        width: 100%;
        border-collapse: collapse;
    }

    .table-custom th {
        background: #f8f9fa;
        color: #1e293b;
        font-weight: 700;
        padding: 1rem;
        border-bottom: 2px solid #e2e8f0;
        text-align: left;
    }

    .table-custom td {
        padding: 1rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .table-custom tbody tr:hover {
        background: #f8f9fa;
    }

    [data-theme="dark"] .stat-box,
    [data-theme="dark"] .chart-section {
        background-color: #252d42;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }

    [data-theme="dark"] .stat-box,
    [data-theme="dark"] .chart-section {
        color: #e8e8e8;
    }

    [data-theme="dark"] .table-custom th {
        background: #1a1a2e;
        color: #e8e8e8;
        border-bottom-color: #374151;
    }

    [data-theme="dark"] .table-custom td {
        border-bottom-color: #374151;
    }

    [data-theme="dark"] .table-custom tbody tr:hover {
        background: #1f2937;
    }
</style>

<div class="container-fluid dashboard-main">
    <div class="container">
        <h2 class="mb-4" style="color: #1e293b; font-weight: 700;">
            <i class="fas fa-chart-line"></i> Admin Statistics Dashboard
        </h2>

        <!-- Key Metrics -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-box">
                    <div class="stat-number"><?php echo $total_students; ?></div>
                    <div class="stat-label"><i class="fas fa-users"></i> Total Students</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-box orange">
                    <div class="stat-number"><?php echo $pending_registrations; ?></div>
                    <div class="stat-label"><i class="fas fa-clock"></i> Pending Approvals</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-box green">
                    <div class="stat-number"><?php echo $approved_students; ?></div>
                    <div class="stat-label"><i class="fas fa-check-circle"></i> Approved Students</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-box purple">
                    <div class="stat-number"><?php echo $paid_fees; ?></div>
                    <div class="stat-label"><i class="fas fa-credit-card"></i> Fees Paid</div>
                </div>
            </div>
        </div>

        <!-- Payment Statistics -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-box green">
                    <div class="stat-number">KES <?php echo number_format($total_revenue, 0); ?></div>
                    <div class="stat-label"><i class="fas fa-money-bill"></i> Total Revenue</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-box green">
                    <div class="stat-number"><?php echo $completed_payments; ?></div>
                    <div class="stat-label"><i class="fas fa-check"></i> Completed Payments</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-box red">
                    <div class="stat-number"><?php echo $failed_payments; ?></div>
                    <div class="stat-label"><i class="fas fa-times"></i> Failed Payments</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-box">
                    <div class="stat-number"><?php echo $unpaid_fees; ?></div>
                    <div class="stat-label"><i class="fas fa-exclamation-triangle"></i> Unpaid Fees</div>
                </div>
            </div>
        </div>

        <!-- Academic Statistics -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stat-box">
                    <div class="stat-number"><?php echo $total_departments; ?></div>
                    <div class="stat-label"><i class="fas fa-building"></i> Departments</div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-box">
                    <div class="stat-number"><?php echo $total_courses; ?></div>
                    <div class="stat-label"><i class="fas fa-book"></i> Total Courses</div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-box">
                    <div class="stat-number"><?php echo round(($paid_fees / max($total_students, 1)) * 100, 1); ?>%</div>
                    <div class="stat-label"><i class="fas fa-chart-pie"></i> Payment Rate</div>
                </div>
            </div>
        </div>

        <!-- Chart Sections -->
        <div class="row">
            <!-- Top Courses -->
            <div class="col-lg-6 mb-4">
                <div class="chart-section">
                    <h5><i class="fas fa-bar-chart"></i> Top 10 Most Enrolled Courses</h5>
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Course Name</th>
                                    <th>Enrollments</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($course = $course_enrollments->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($course['name']); ?></td>
                                    <td>
                                        <span class="badge" style="background: #0d6efd;">
                                            <?php echo $course['enrollments']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Recent Registrations -->
            <div class="col-lg-6 mb-4">
                <div class="chart-section">
                    <h5><i class="fas fa-user-check"></i> Recent Student Registrations</h5>
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($student = $recent_students->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                                    <td>
                                        <span class="badge" style="background: <?php echo $student['status'] === 'approved' ? '#198754' : ($student['status'] === 'pending' ? '#ffc107' : '#dc3545'); ?>;">
                                            <?php echo ucfirst($student['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($student['created_at'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fee Status Breakdown -->
        <div class="chart-section mb-4">
            <h5><i class="fas fa-wallet"></i> Fee Collection Summary</h5>
            <div class="row text-center">
                <div class="col-md-4">
                    <p style="color: #6c757d; font-size: 0.9rem;">Paid</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #198754;">
                        <?php echo $paid_fees; ?> students
                        (<?php echo round(($paid_fees / max($total_students, 1)) * 100, 1); ?>%)
                    </p>
                </div>
                <div class="col-md-4">
                    <p style="color: #6c757d; font-size: 0.9rem;">Pending</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #ffc107;">
                        <?php echo $unpaid_fees; ?> students
                        (<?php echo round(($unpaid_fees / max($total_students, 1)) * 100, 1); ?>%)
                    </p>
                </div>
                <div class="col-md-4">
                    <p style="color: #6c757d; font-size: 0.9rem;">Registration Status</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #0d6efd;">
                        <?php echo round(($approved_students / max($total_students, 1)) * 100, 1); ?>% Approved
                    </p>
                </div>
            </div>
        </div>

        <a href="dashboard.php" class="btn btn-primary mb-4">
            <i class="fas fa-arrow-left"></i> Back to Admin Panel
        </a>
    </div>
</div>

<?php include("../includes/footer.php"); ?>