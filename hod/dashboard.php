<?php
session_start();
include("../config/db.php");

// Check if user is HOD
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hod'){
    header("Location: ../auth/login.php");
    exit();
}

$hod_id = $_SESSION['user_id'];

// Get HOD information and their department
$hod = $conn->query("SELECT h.*, d.name AS dept_name FROM hods h 
                      LEFT JOIN departments d ON h.department_id = d.id
                      WHERE h.id = '$hod_id'")->fetch_assoc();

// Get department students
$students = $conn->query("SELECT * FROM students WHERE department_id='{$hod['department_id']}' AND role='student' ORDER BY name ASC");

// Get statistics
$total_students = $students->num_rows;
$approved = $conn->query("SELECT COUNT(*) as count FROM students WHERE department_id='{$hod['department_id']}' AND status='approved' AND role='student'")->fetch_assoc()['count'];
$paid = $conn->query("SELECT COUNT(*) as count FROM students WHERE department_id='{$hod['department_id']}' AND fee_status='paid' AND role='student'")->fetch_assoc()['count'];

// Refresh students query
$students = $conn->query("SELECT * FROM students WHERE department_id='{$hod['department_id']}' AND role='student' ORDER BY name ASC");
?>

<?php include("../includes/header.php"); ?>

<style>
    * {
        --primary: #6f42c1;
        --primary-dark: #5a32a3;
        --secondary: #6c757d;
        --light: #f8f9fa;
        --border: #e2e8f0;
    }

    body.dark-mode {
        background-color: #1a1a1a;
        color: #f5f5f5;
    }

    .dashboard-wrapper {
        display: flex;
        min-height: calc(100vh - 70px);
        background: #f8f9fa;
    }

    body.dark-mode .dashboard-wrapper {
        background: #0f0f0f;
    }

    /* Sidebar Styles */
    .sidebar {
        width: 250px;
        background: white;
        border-right: 1px solid var(--border);
        padding: 0;
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        overflow-y: auto;
        box-shadow: 2px 0 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        z-index: 100;
    }

    body.dark-mode .sidebar {
        background: #1a1a1a;
        border-right-color: #2d2d2d;
    }

    .sidebar-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(135deg, var(--primary) 0%, #0d6efd 100%);
        color: white;
    }

    body.dark-mode .sidebar-header {
        border-bottom-color: #2d2d2d;
    }

    .sidebar-header h5 {
        margin: 0;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .sidebar-header p {
        margin: 0.5rem 0 0 0;
        font-size: 0.85rem;
        opacity: 0.9;
    }

    .sidebar-menu {
        padding: 1rem 0;
        list-style: none;
        margin: 0;
    }

    .sidebar-menu li {
        margin: 0;
    }

    .sidebar-menu a {
        display: flex;
        align-items: center;
        padding: 1rem 1.5rem;
        color: #475569;
        text-decoration: none;
        transition: all 0.2s ease;
        border-left: 3px solid transparent;
        cursor: pointer;
    }

    body.dark-mode .sidebar-menu a {
        color: #b0b0b0;
    }

    .sidebar-menu a:hover {
        background: #f1f5f9;
        border-left-color: var(--primary);
        color: var(--primary);
    }

    body.dark-mode .sidebar-menu a:hover {
        background: #2d2d2d;
        color: #0dcaf0;
    }

    .sidebar-menu a.active {
        background: #f0e6ff;
        border-left-color: var(--primary);
        color: var(--primary);
        font-weight: 600;
    }

    body.dark-mode .sidebar-menu a.active {
        background: #1a2a3a;
        color: #0dcaf0;
    }

    .sidebar-menu i {
        width: 20px;
        margin-right: 12px;
        text-align: center;
        font-size: 1.1rem;
    }

    /* Main Content Styles */
    .main-content {
        margin-left: 250px;
        padding: 2rem;
        flex: 1;
        width: calc(100% - 250px);
        overflow-y: auto;
        overflow-x: hidden;
        position: relative;
    }

    body.dark-mode .main-content {
        color: #f5f5f5;
    }

    .content-section {
        display: none !important;
        visibility: hidden;
        position: absolute;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .content-section.active {
        display: block !important;
        visibility: visible;
        position: relative;
        opacity: 1;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Page Header */
    .page-header {
        margin-bottom: 2rem;
    }

    .page-header h2 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    body.dark-mode .page-header h2 {
        color: #f5f5f5;
    }

    .page-header p {
        color: #6c757d;
        font-size: 0.95rem;
        margin: 0;
    }

    body.dark-mode .page-header p {
        color: #b0b0b0;
    }

    /* Cards */
    .card-custom {
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
    }

    body.dark-mode .card-custom {
        background: #1a1a1a;
        border-color: #2d2d2d;
    }

    .card-custom:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .card-custom h5 {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    body.dark-mode .card-custom h5 {
        color: #f5f5f5;
    }

    .card-custom h5 i {
        color: var(--primary);
        font-size: 1.3rem;
    }

    /* Stat Cards */
    .stat-box {
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s ease;
        margin-bottom: 1rem;
    }

    body.dark-mode .stat-box {
        background: #1a1a1a;
        border-color: #2d2d2d;
    }

    .stat-box.primary {
        border-top: 3px solid var(--primary);
        background: linear-gradient(135deg, rgba(111, 66, 193, 0.05) 0%, rgba(13, 110, 253, 0.05) 100%);
    }

    .stat-box h6 {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .stat-box p {
        color: #6c757d;
        font-size: 0.9rem;
        margin: 0;
    }

    body.dark-mode .stat-box p {
        color: #b0b0b0;
    }

    /* Status Badge */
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

    /* Table */
    .table-custom {
        width: 100%;
        border-collapse: collapse;
    }

    .table-custom th {
        background: #f1f5f9;
        color: #1e293b;
        font-weight: 700;
        padding: 1rem;
        border-bottom: 2px solid var(--border);
        text-align: left;
    }

    body.dark-mode .table-custom th {
        background: #2d2d2d;
        color: #f5f5f5;
    }

    .table-custom td {
        padding: 1rem;
        border-bottom: 1px solid var(--border);
    }

    body.dark-mode .table-custom td {
        border-bottom-color: #2d2d2d;
    }

    .table-custom tbody tr:hover {
        background: #f8fafc;
    }

    body.dark-mode .table-custom tbody tr:hover {
        background: #1a1a1a;
    }

    /* Button */
    .btn-custom {
        padding: 0.65rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-view {
        background: var(--primary);
        color: white;
        text-decoration: none;
        display: inline-block;
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        font-size: 0.85rem;
    }

    .btn-view:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
            top: 0;
            border-right: none;
            border-bottom: 1px solid var(--border);
        }

        .main-content {
            margin-left: 0;
            width: 100%;
            padding: 1rem;
        }

        .sidebar-menu {
            display: flex;
            overflow-x: auto;
            padding: 1rem;
        }

        .sidebar-menu a {
            padding: 0.75rem 1rem;
            white-space: nowrap;
            flex-shrink: 0;
        }
    }
</style>

<div class="dashboard-wrapper">
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h5><i class="fas fa-chalkboard-user"></i> HOD Panel</h5>
            <p><?php echo htmlspecialchars($hod['name'] ?? 'HOD'); ?></p>
        </div>
        <ul class="sidebar-menu">
            <li><a class="menu-link active" data-section="overview"><i class="fas fa-home"></i> Overview</a></li>
            <li><a class="menu-link" data-section="students"><i class="fas fa-users"></i> Students List</a></li>
            <li><a class="menu-link" data-section="statistics"><i class="fas fa-chart-bar"></i> Statistics</a></li>
            <li><a href="../auth/logout.php" style="color: #ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- OVERVIEW SECTION -->
        <div class="content-section active" id="overview">
            <div class="page-header">
                <h2><i class="fas fa-home"></i> Dashboard Overview</h2>
                <p>Department: <strong><?php echo htmlspecialchars($hod['dept_name']); ?></strong></p>
            </div>

            <!-- Key Stats -->
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="stat-box primary">
                        <i class="fas fa-users" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                        <h6><?php echo $total_students; ?></h6>
                        <p>Total Students</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-box primary">
                        <i class="fas fa-check-circle" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                        <h6><?php echo $approved; ?></h6>
                        <p>Approved Students</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-box primary">
                        <i class="fas fa-wallet" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                        <h6><?php echo $paid; ?></h6>
                        <p>Fees Paid</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-box primary">
                        <i class="fas fa-hourglass-half" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                        <h6><?php echo $total_students - $approved; ?></h6>
                        <p>Pending Approval</p>
                    </div>
                </div>
            </div>

            <!-- Quick Info -->
            <div class="row mt-4">
                <div class="col-lg-6">
                    <div class="card-custom">
                        <h5><i class="fas fa-info-circle"></i> Department Information</h5>
                        <table class="w-100" style="font-size: 0.9rem;">
                            <tr style="border-bottom: 1px solid var(--border); padding: 0.5rem 0;">
                                <td style="padding: 0.5rem 0;"><strong>Department:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;"><?php echo htmlspecialchars($hod['dept_name']); ?></td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--border); padding: 0.5rem 0;">
                                <td style="padding: 0.5rem 0;"><strong>HOD Name:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;"><?php echo htmlspecialchars($hod['name']); ?></td>
                            </tr>
                            <tr>
                                <td style="padding: 0.5rem 0;"><strong>Email:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;"><?php echo htmlspecialchars($hod['email']); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card-custom">
                        <h5><i class="fas fa-tasks"></i> Quick Summary</h5>
                        <table class="w-100" style="font-size: 0.9rem;">
                            <tr style="border-bottom: 1px solid var(--border); padding: 0.5rem 0;">
                                <td style="padding: 0.5rem 0;"><strong>Approval Rate:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;"><?php echo $total_students > 0 ? round(($approved / $total_students) * 100) : 0; ?>%</td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--border); padding: 0.5rem 0;">
                                <td style="padding: 0.5rem 0;"><strong>Payment Rate:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;"><?php echo $total_students > 0 ? round(($paid / $total_students) * 100) : 0; ?>%</td>
                            </tr>
                            <tr>
                                <td style="padding: 0.5rem 0;"><strong>Pending:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;"><?php echo $total_students - $approved; ?> students</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- STUDENTS LIST SECTION -->
        <div class="content-section" id="students">
            <div class="page-header">
                <h2><i class="fas fa-users"></i> Students List</h2>
                <p>All students in <?php echo htmlspecialchars($hod['dept_name']); ?> department</p>
            </div>

            <div class="card-custom">
                <div style="overflow-x: auto;">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Fee Status</th>
                                <th>Courses</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($students->num_rows > 0): ?>
                                <?php $students->data_seek(0); while($student = $students->fetch_assoc()): ?>
                                <?php 
                                    $course_count = $conn->query("SELECT COUNT(*) as count FROM student_courses WHERE student_id='{$student['id']}")->fetch_assoc()['count'];
                                ?>
                                <tr>
                                    <td><strong>STD-<?php echo str_pad($student['id'], 5, '0', STR_PAD_LEFT); ?></strong></td>
                                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                                    <td><?php echo htmlspecialchars($student['phone_number'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($student['status']); ?>">
                                            <?php echo ucfirst($student['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($student['fee_status']); ?>">
                                            <?php echo ucfirst($student['fee_status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $course_count; ?></td>
                                    <td>
                                        <a href="view_student.php?id=<?php echo $student['id']; ?>" class="btn-view">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 2rem; color: #6c757d;">
                                        <i class="fas fa-inbox"></i> No students found in your department.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- STATISTICS SECTION -->
        <div class="content-section" id="statistics">
            <div class="page-header">
                <h2><i class="fas fa-chart-bar"></i> Department Statistics</h2>
                <p>Detailed analytics and insights</p>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="card-custom">
                        <h5><i class="fas fa-bar-chart"></i> Status Distribution</h5>
                        <div style="padding: 1.5rem 0;">
                            <div style="margin-bottom: 1.5rem;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                    <strong>Approved</strong>
                                    <span><?php echo $approved; ?> (<?php echo $total_students > 0 ? round(($approved / $total_students) * 100) : 0; ?>%)</span>
                                </div>
                                <div style="background: #e2e8f0; border-radius: 8px; height: 10px; overflow: hidden;">
                                    <div style="background: #10b981; height: 100%; width: <?php echo $total_students > 0 ? ($approved / $total_students) * 100 : 0; ?>%;"></div>
                                </div>
                            </div>
                            <div style="margin-bottom: 1.5rem;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                    <strong>Pending</strong>
                                    <span><?php echo $total_students - $approved; ?> (<?php echo $total_students > 0 ? round((($total_students - $approved) / $total_students) * 100) : 0; ?>%)</span>
                                </div>
                                <div style="background: #e2e8f0; border-radius: 8px; height: 10px; overflow: hidden;">
                                    <div style="background: #f59e0b; height: 100%; width: <?php echo $total_students > 0 ? (($total_students - $approved) / $total_students) * 100 : 0; ?>%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card-custom">
                        <h5><i class="fas fa-credit-card"></i> Fee Status Distribution</h5>
                        <div style="padding: 1.5rem 0;">
                            <div style="margin-bottom: 1.5rem;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                    <strong>Fees Paid</strong>
                                    <span><?php echo $paid; ?> (<?php echo $total_students > 0 ? round(($paid / $total_students) * 100) : 0; ?>%)</span>
                                </div>
                                <div style="background: #e2e8f0; border-radius: 8px; height: 10px; overflow: hidden;">
                                    <div style="background: #10b981; height: 100%; width: <?php echo $total_students > 0 ? ($paid / $total_students) * 100 : 0; ?>%;"></div>
                                </div>
                            </div>
                            <div style="margin-bottom: 1.5rem;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                    <strong>Unpaid</strong>
                                    <span><?php echo $total_students - $paid; ?> (<?php echo $total_students > 0 ? round((($total_students - $paid) / $total_students) * 100) : 0; ?>%)</span>
                                </div>
                                <div style="background: #e2e8f0; border-radius: 8px; height: 10px; overflow: hidden;">
                                    <div style="background: #ef4444; height: 100%; width: <?php echo $total_students > 0 ? (($total_students - $paid) / $total_students) * 100 : 0; ?>%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.menu-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            
            // Remove active class from all links
            document.querySelectorAll('.menu-link').forEach(l => l.classList.remove('active'));
            // Add active class to clicked link
            link.classList.add('active');
            
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show clicked section
            const sectionId = link.getAttribute('data-section');
            document.getElementById(sectionId).classList.add('active');
        });
    });

    // Set first menu item as active on page load
    document.querySelector('.menu-link[data-section="overview"]').classList.add('active');
</script>

<?php include("../includes/footer.php"); ?>