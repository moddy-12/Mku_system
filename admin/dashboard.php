<?php
session_start();
include("../config/db.php");

// Check login
if(!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'hod' && $_SESSION['role'] != 'superadmin')){
    header("Location: ../auth/login.php");
    exit();
}

// Handle student approval/rejection
if(isset($_POST['update_status'])){
    $student_id = $_POST['student_id'];
    $new_status = $_POST['status']; // approved, rejected, pending

    $conn->query("UPDATE students SET status='$new_status' WHERE id='$student_id'");
    $success = "Student status updated successfully!";
}

// Fetch students for HOD/admin
if($_SESSION['role'] == 'hod'){
    // HOD sees only students in their department
    $hod_id = $_SESSION['user_id'];
    $hod = $conn->query("SELECT * FROM hods WHERE id='$hod_id'")->fetch_assoc();
    $department_id = $hod['department_id'];
    $students = $conn->query("SELECT * FROM students WHERE department_id='$department_id' ORDER BY id DESC");
} else {
    // Superadmin sees all students
    $students = $conn->query("SELECT * FROM students ORDER BY id DESC");
}
?>

<?php include("../includes/header.php"); ?>

<style>
    * {
        --primary: #1e40af;
        --primary-dark: #1d4ed8;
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
        background: linear-gradient(135deg, var(--primary) 0%, #1e3a8a 100%);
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
        color: #60a5fa;
    }

    .sidebar-menu a.active {
        background: #eff6ff;
        border-left-color: var(--primary);
        color: var(--primary);
        font-weight: 600;
    }

    body.dark-mode .sidebar-menu a.active {
        background: #1a2a3a;
        color: #60a5fa;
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
        background: linear-gradient(135deg, rgba(30, 64, 175, 0.05) 0%, rgba(30, 58, 138, 0.05) 100%);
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

    .status-rejected {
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

    /* Action Buttons */
    .action-card {
        display: block;
        padding: 1.5rem;
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
        text-decoration: none;
        color: #1e293b;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    body.dark-mode .action-card {
        background: #1a1a1a;
        border-color: #2d2d2d;
        color: #f5f5f5;
    }

    .action-card:hover {
        text-decoration: none;
        color: var(--primary);
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .action-card i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        display: block;
        color: var(--primary);
    }

    .action-card h6 {
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .action-card p {
        margin: 0;
        color: #6c757d;
        font-size: 0.9rem;
    }

    body.dark-mode .action-card p {
        color: #b0b0b0;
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

<!-- Dashboard Wrapper -->
<div class="dashboard-wrapper">
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h5><i class="fas fa-tachometer-alt"></i> Admin Panel</h5>
            <p><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
        </div>
        <ul class="sidebar-menu">
            <li><a class="menu-link active" data-section="overview"><i class="fas fa-home"></i> Overview</a></li>
            <li><a class="menu-link" data-section="students"><i class="fas fa-users"></i> Students</a></li>
            <li><a class="menu-link" data-section="manage"><i class="fas fa-cogs"></i> Manage</a></li>
            <li><a href="../auth/logout.php" style="color: #ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Alert Messages -->
        <?php if(isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" style="border-radius: 12px; border: 1px solid #d1e7dd;">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif; ?>

        <!-- OVERVIEW SECTION -->
        <div class="content-section active" id="overview">
            <div class="page-header">
                <h2><i class="fas fa-home"></i> Dashboard Overview</h2>
                <p>System statistics and quick actions</p>
            </div>

            <!-- Quick Stats -->
            <div class="row mb-4">
                <div class="col-md-6 col-lg-3">
                    <div class="stat-box primary">
                        <i class="fas fa-users" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                        <h6><?php echo $students->num_rows; ?></h6>
                        <p>Total Students</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-box primary">
                        <i class="fas fa-check-circle" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                        <h6><?php echo $conn->query("SELECT COUNT(*) as count FROM students WHERE status='approved'")->fetch_assoc()['count']; ?></h6>
                        <p>Approved</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-box primary">
                        <i class="fas fa-hourglass-half" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                        <h6><?php echo $conn->query("SELECT COUNT(*) as count FROM students WHERE status='pending'")->fetch_assoc()['count']; ?></h6>
                        <p>Pending</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-box primary">
                        <i class="fas fa-wallet" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                        <h6><?php echo $conn->query("SELECT COUNT(*) as count FROM students WHERE fee_status='paid'")->fetch_assoc()['count']; ?></h6>
                        <p>Fees Paid</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-3">
                    <a href="add_department.php" class="action-card">
                        <i class="fas fa-building"></i>
                        <h6>Add Department</h6>
                        <p>Create new department</p>
                    </a>
                </div>
                <div class="col-md-6 col-lg-3 mb-3">
                    <a href="add_course.php" class="action-card">
                        <i class="fas fa-book"></i>
                        <h6>Add Course</h6>
                        <p>Create new course</p>
                    </a>
                </div>
                <div class="col-md-6 col-lg-3 mb-3">
                    <a href="add_hod.php" class="action-card">
                        <i class="fas fa-user-tie"></i>
                        <h6>Add HOD/Admin</h6>
                        <p>Register new staff</p>
                    </a>
                </div>
                <div class="col-md-6 col-lg-3 mb-3">
                    <a href="add_admin.php" class="action-card">
                        <i class="fas fa-user-shield"></i>
                        <h6>Add Admin</h6>
                        <p>Create admin account</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- STUDENTS SECTION -->
        <div class="content-section" id="students">
            <div class="page-header">
                <h2><i class="fas fa-users"></i> Student Management</h2>
                <p>Approve, reject, or view student profiles</p>
            </div>

            <div class="card-custom">
                <div style="overflow-x: auto;">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th>Fee Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $students->data_seek(0); // Reset pointer
                            if($students->num_rows > 0):
                                while($row = $students->fetch_assoc()): 
                                    $dept = $conn->query("SELECT name FROM departments WHERE id=".$row['department_id'])->fetch_assoc();
                            ?>
                            <tr>
                                <td><strong>#<?php echo $row['id']; ?></strong></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($dept['name'] ?? 'N/A'); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($row['fee_status']); ?>" style="background: <?php echo $row['fee_status'] == 'paid' ? '#d1e7dd' : '#f8d7da'; ?>; color: <?php echo $row['fee_status'] == 'paid' ? '#0f5132' : '#842029'; ?>;">
                                        <?php echo ucfirst($row['fee_status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="student_id" value="<?php echo $row['id']; ?>">
                                            <select name="status" style="padding: 0.4rem; border: 1px solid var(--border); border-radius: 6px; font-size: 0.85rem;">
                                                <option value="pending" <?php if($row['status']=='pending') echo 'selected'; ?>>Pending</option>
                                                <option value="approved" <?php if($row['status']=='approved') echo 'selected'; ?>>Approve</option>
                                                <option value="rejected" <?php if($row['status']=='rejected') echo 'selected'; ?>>Reject</option>
                                            </select>
                                            <button type="submit" name="update_status" style="padding: 0.4rem 0.8rem; background: var(--primary); color: white; border: none; border-radius: 6px; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
                                                <i class="fas fa-save"></i>
                                            </button>
                                        </form>
                                        <a href="view_student_profile.php?id=<?php echo $row['id']; ?>" style="padding: 0.4rem 0.8rem; background: #6c757d; color: white; border: none; border-radius: 6px; font-size: 0.85rem; text-decoration: none;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 2rem; color: #6c757d;">
                                    <i class="fas fa-inbox"></i> No students found
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MANAGE SECTION -->
        <div class="content-section" id="manage">
            <div class="page-header">
                <h2><i class="fas fa-cogs"></i> System Management</h2>
                <p>Manage departments, courses, and staff</p>
            </div>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card-custom">
                        <h5><i class="fas fa-building"></i> Departments</h5>
                        <p style="color: #6c757d; margin-bottom: 1.5rem;">Manage academic departments and their information</p>
                        <a href="add_department.php" style="display: inline-block; padding: 0.75rem 1.5rem; background: var(--primary); color: white; border-radius: 8px; text-decoration: none; font-weight: 600;">
                            <i class="fas fa-plus"></i> Add New Department
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card-custom">
                        <h5><i class="fas fa-book"></i> Courses</h5>
                        <p style="color: #6c757d; margin-bottom: 1.5rem;">Create and manage courses for departments</p>
                        <a href="add_course.php" style="display: inline-block; padding: 0.75rem 1.5rem; background: var(--primary); color: white; border-radius: 8px; text-decoration: none; font-weight: 600;">
                            <i class="fas fa-plus"></i> Add New Course
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card-custom">
                        <h5><i class="fas fa-user-tie"></i> HOD/Admin Staff</h5>
                        <p style="color: #6c757d; margin-bottom: 1.5rem;">Register new heads of department and admin staff</p>
                        <a href="add_hod.php" style="display: inline-block; padding: 0.75rem 1.5rem; background: var(--primary); color: white; border-radius: 8px; text-decoration: none; font-weight: 600;">
                            <i class="fas fa-plus"></i> Add HOD/Admin
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card-custom">
                        <h5><i class="fas fa-user-shield"></i> System Administrators</h5>
                        <p style="color: #6c757d; margin-bottom: 1.5rem;">Create and manage system administrator accounts</p>
                        <a href="add_admin.php" style="display: inline-block; padding: 0.75rem 1.5rem; background: var(--primary); color: white; border-radius: 8px; text-decoration: none; font-weight: 600;">
                            <i class="fas fa-plus"></i> Add Admin
                        </a>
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