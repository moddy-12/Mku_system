<?php
session_start();
include("../config/db.php");

// Check login
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../auth/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Get student info
$student = $conn->query("SELECT s.*, d.name AS dept_name FROM students s 
                         LEFT JOIN departments d ON s.department_id=d.id
                         WHERE s.id='$student_id'")->fetch_assoc();

// Fetch courses for the department
$department_id = $student['department_id'];
$courses = $conn->query("SELECT * FROM courses WHERE department_id='$department_id'");

// Fetch registered courses
$registered = $conn->query("
    SELECT c.*, c.id as course_id FROM student_courses sc
    JOIN courses c ON sc.course_id = c.id
    WHERE sc.student_id='$student_id'
");

// Handle unit registration
$success = '';
if(isset($_POST['register'])){
    if($student['status'] != 'approved'){
        $success = "You cannot register: Awaiting admin approval.";
    } elseif($student['fee_status'] != 'paid'){
        $success = "You cannot register: Please pay your fees first.";
    } else {
        $selected_courses = $_POST['courses'] ?? [];
        foreach($selected_courses as $course_id){
            $exists = $conn->query("SELECT * FROM student_courses WHERE student_id='$student_id' AND course_id='$course_id'");
            if($exists->num_rows == 0){
                $conn->query("INSERT INTO student_courses (student_id, course_id) VALUES ('$student_id','$course_id')");
            }
        }
        $success = "Courses registered successfully!";
        // Refresh registered courses
        $registered = $conn->query("
            SELECT c.*, c.id as course_id FROM student_courses sc
            JOIN courses c ON sc.course_id = c.id
            WHERE sc.student_id='$student_id'
        ");
    }
}
?>

<?php include("../includes/header.php"); ?>

<style>
    * {
        --primary: #0d6efd;
        --primary-dark: #0b5ed7;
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
        background: linear-gradient(135deg, var(--primary) 0%, #0dcaf0 100%);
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
        background: #e7f1ff;
        border-left-color: var(--primary);
        color: var(--primary);
        font-weight: 600;
    }

    body.dark-mode .sidebar-menu a.active {
        background: #1a3a4a;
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
        background: linear-gradient(135deg, rgba(13, 110, 253, 0.05) 0%, rgba(13, 202, 240, 0.05) 100%);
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

    /* Alert */
    .alert-custom {
        border-radius: 12px;
        border: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        margin-bottom: 1.5rem;
    }

    /* Course Item */
    .course-item {
        background: #f8f9fa;
        border-left: 3px solid var(--primary);
        padding: 1rem;
        margin-bottom: 1rem;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    body.dark-mode .course-item {
        background: #2d2d2d;
    }

    .course-item:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .course-item h6 {
        color: var(--primary);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .course-item p {
        margin: 0.25rem 0;
        color: #6c757d;
        font-size: 0.9rem;
    }

    body.dark-mode .course-item p {
        color: #b0b0b0;
    }

    /* Form */
    .form-check {
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 0.75rem;
        transition: all 0.2s ease;
    }

    body.dark-mode .form-check {
        background: #2d2d2d;
    }

    .form-check:hover {
        background: #e9ecef;
    }

    body.dark-mode .form-check:hover {
        background: #383838;
    }

    .form-check-input {
        width: 1.25rem;
        height: 1.25rem;
        margin-top: 0.3rem;
        accent-color: var(--primary);
    }

    /* Button */
    .btn-custom {
        padding: 0.65rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-primary-custom {
        background: var(--primary);
        color: white;
    }

    .btn-primary-custom:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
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
            <h5><i class="fas fa-user-graduate"></i> Dashboard</h5>
            <p><?php echo $student['name']; ?></p>
        </div>
        <ul class="sidebar-menu">
            <li><a class="menu-link active" data-section="overview"><i class="fas fa-home"></i> Overview</a></li>
            <li><a class="menu-link" data-section="profile"><i class="fas fa-user"></i> My Profile</a></li>
            <li><a class="menu-link" data-section="registered"><i class="fas fa-book"></i> Registered Courses</a></li>
            <li><a class="menu-link" data-section="available"><i class="fas fa-graduation-cap"></i> Available Courses</a></li>
            <?php if($student['fee_status'] != 'paid'): ?>
                <li><a class="menu-link" data-section="payment"><i class="fas fa-wallet"></i> Pay Fees</a></li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Alert Messages -->
        <?php if($success): ?>
            <div class="alert alert-<?php echo strpos($success, 'cannot') !== false ? 'warning' : 'success'; ?> alert-custom alert-dismissible fade show">
                <i class="fas fa-<?php echo strpos($success, 'cannot') !== false ? 'exclamation-triangle' : 'check-circle'; ?>"></i>
                <?php echo $success; ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif; ?>

        <!-- OVERVIEW SECTION -->
        <div class="content-section active" id="overview">
            <div class="page-header">
                <h2><i class="fas fa-home"></i> Dashboard Overview</h2>
                <p>Welcome back, <?php echo $student['name']; ?>! Here's your current status.</p>
            </div>

            <!-- Stats Row -->
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="stat-box primary">
                        <i class="fas fa-building" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                        <h6><?php echo $student['dept_name'] ?? 'N/A'; ?></h6>
                        <p>Department</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-box primary">
                        <i class="fas fa-id-card" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                        <h6><?php echo $student['id']; ?></h6>
                        <p>Student ID</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-box primary">
                        <i class="fas fa-check-circle" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                        <div class="status-badge status-<?php echo strtolower($student['status']); ?>">
                            <?php echo ucfirst($student['status']); ?>
                        </div>
                        <p style="margin-top: 0.5rem;">Account Status</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-box primary">
                        <i class="fas fa-wallet" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                        <div class="status-badge status-<?php echo strtolower($student['fee_status']); ?>">
                            <?php echo ucfirst($student['fee_status']); ?>
                        </div>
                        <p style="margin-top: 0.5rem;">Fee Status</p>
                    </div>
                </div>
            </div>

            <!-- Key Info Cards -->
            <div class="row mt-4">
                <div class="col-lg-6">
                    <div class="card-custom">
                        <h5><i class="fas fa-info-circle"></i> Account Information</h5>
                        <table class="w-100" style="font-size: 0.9rem;">
                            <tr style="border-bottom: 1px solid var(--border); padding: 0.5rem 0;">
                                <td style="padding: 0.5rem 0;"><strong>Email:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;"><?php echo $student['email']; ?></td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--border); padding: 0.5rem 0;">
                                <td style="padding: 0.5rem 0;"><strong>Phone:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;"><?php echo $student['phone_number'] ?? 'Not provided'; ?></td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--border); padding: 0.5rem 0;">
                                <td style="padding: 0.5rem 0;"><strong>Registered:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;"><?php echo date('M d, Y', strtotime($student['created_at'] ?? date('Y-m-d'))); ?></td>
                            </tr>
                            <tr>
                                <td style="padding: 0.5rem 0;"><strong>Fee Amount:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;">KES <?php echo number_format($student['fee_amount'] ?? 50000, 2); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card-custom">
                        <h5><i class="fas fa-chart-bar"></i> Academic Summary</h5>
                        <table class="w-100" style="font-size: 0.9rem;">
                            <tr style="border-bottom: 1px solid var(--border); padding: 0.5rem 0;">
                                <td style="padding: 0.5rem 0;"><strong>Courses Registered:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;">
                                    <?php 
                                    $count = $conn->query("SELECT COUNT(*) as count FROM student_courses WHERE student_id='$student_id'")->fetch_assoc()['count'];
                                    echo $count;
                                    ?>
                                </td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--border); padding: 0.5rem 0;">
                                <td style="padding: 0.5rem 0;"><strong>Available Courses:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;">
                                    <?php echo $courses->num_rows; ?>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0.5rem 0;"><strong>Can Register:</strong></td>
                                <td style="padding: 0.5rem 0; text-align: right;">
                                    <?php echo ($student['status'] == 'approved' && $student['fee_status'] == 'paid') ? '<span class="status-badge status-approved">Yes</span>' : '<span class="status-badge status-unpaid">No</span>'; ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <?php if($student['fee_status'] != 'paid'): ?>
                <div class="card-custom" style="background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%); border-left: 4px solid #ffc107;">
                    <h5 style="color: #664d03;"><i class="fas fa-exclamation-triangle"></i> Payment Required</h5>
                    <p style="color: #664d03; margin-bottom: 1rem;">You need to pay your school fees to register for courses and access full student services.</p>
                    <a class="menu-link btn btn-custom btn-primary-custom" data-section="payment">
                        <i class="fas fa-mobile-alt"></i> Proceed to Payment
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- PROFILE SECTION -->
        <div class="content-section" id="profile">
            <div class="page-header">
                <h2><i class="fas fa-user"></i> My Profile</h2>
                <p>View and manage your personal information</p>
            </div>
            <div class="card-custom">
                <div style="text-align: center; padding: 2rem;">
                    <i class="fas fa-user-circle" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                    <h5 style="margin-bottom: 0.5rem;"><?php echo $student['name']; ?></h5>
                    <p style="margin-bottom: 1.5rem;">ID: <?php echo $student['id']; ?></p>
                    <a href="profile.php" class="btn btn-custom btn-primary-custom">
                        <i class="fas fa-arrow-right"></i> View Full Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- REGISTERED COURSES SECTION -->
        <div class="content-section" id="registered">
            <div class="page-header">
                <h2><i class="fas fa-book"></i> Registered Courses</h2>
                <p>Courses you have registered for this semester</p>
            </div>

            <?php 
            $registered = $conn->query("
                SELECT c.*, c.id as course_id FROM student_courses sc
                JOIN courses c ON sc.course_id = c.id
                WHERE sc.student_id='$student_id'
            ");
            
            if($registered->num_rows > 0): 
            ?>
                <div class="row">
                    <?php while($course = $registered->fetch_assoc()): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="course-item">
                                <h6><i class="fas fa-book-open"></i> <?php echo $course['name']; ?></h6>
                                <p><strong>Code:</strong> <?php echo $course['code'] ?? 'N/A'; ?></p>
                                <p><strong>Department:</strong> <?php echo $course['department_id']; ?></p>
                                <p style="margin-top: 0.75rem; font-size: 0.8rem; color: #6c757d;">
                                    <i class="fas fa-check"></i> Registered
                                </p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="card-custom" style="text-align: center; padding: 2rem;">
                    <i class="fas fa-inbox" style="font-size: 2rem; color: #ccc; margin-bottom: 1rem;"></i>
                    <p style="color: #6c757d;">You haven't registered for any courses yet.</p>
                    <a class="menu-link btn btn-custom btn-primary-custom mt-2" data-section="available">
                        Browse Available Courses
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- AVAILABLE COURSES SECTION -->
        <div class="content-section" id="available">
            <div class="page-header">
                <h2><i class="fas fa-graduation-cap"></i> Available Courses</h2>
                <p>Courses available for registration in your department</p>
            </div>

            <?php if($student['status'] != 'approved'): ?>
                <div class="alert alert-warning alert-custom">
                    <i class="fas fa-exclamation-triangle"></i> Your account is not approved yet. Please wait for admin approval before registering courses.
                </div>
            <?php elseif($student['fee_status'] != 'paid'): ?>
                <div class="alert alert-warning alert-custom">
                    <i class="fas fa-exclamation-triangle"></i> Please pay your fees before registering courses.
                </div>
            <?php else: ?>
                <form method="POST" action="">
                    <div class="card-custom">
                        <h5><i class="fas fa-check-square"></i> Select Courses</h5>
                        
                        <?php 
                        $courses = $conn->query("SELECT * FROM courses WHERE department_id='$department_id'");
                        if($courses->num_rows > 0):
                            while($course = $courses->fetch_assoc()):
                                // Check if already registered
                                $already_registered = $conn->query("SELECT * FROM student_courses WHERE student_id='$student_id' AND course_id='{$course['id']}'")->num_rows > 0;
                        ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="courses[]" value="<?php echo $course['id']; ?>" id="course_<?php echo $course['id']; ?>" <?php echo $already_registered ? 'disabled' : ''; ?>>
                                <label class="form-check-label" for="course_<?php echo $course['id']; ?>">
                                    <strong><?php echo $course['name']; ?></strong>
                                    <br>
                                    <small style="color: #6c757d;">Code: <?php echo $course['code'] ?? 'N/A'; ?></small>
                                    <?php if($already_registered): ?>
                                        <br><small style="color: #0f5132;"><i class="fas fa-check"></i> Already registered</small>
                                    <?php endif; ?>
                                </label>
                            </div>
                        <?php 
                            endwhile;
                        else: 
                        ?>
                            <p class="text-muted text-center py-4">No courses available for your department yet.</p>
                        <?php endif; ?>
                        
                        <?php if($courses->num_rows > 0): ?>
                            <button type="submit" name="register" class="btn btn-custom btn-primary-custom mt-3">
                                <i class="fas fa-save"></i> Register Selected Courses
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <!-- PAYMENT SECTION -->
        <?php if($student['fee_status'] != 'paid'): ?>
            <div class="content-section" id="payment">
                <div class="page-header">
                    <h2><i class="fas fa-wallet"></i> Pay Your Fees</h2>
                    <p>Complete your fee payment to unlock all student features</p>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="card-custom">
                            <h5><i class="fas fa-receipt"></i> Payment Details</h5>
                            <table class="w-100" style="font-size: 0.9rem;">
                                <tr style="border-bottom: 1px solid var(--border); padding: 0.75rem 0;">
                                    <td style="padding: 0.75rem 0;"><strong>Student Name:</strong></td>
                                    <td style="padding: 0.75rem 0; text-align: right;"><?php echo $student['name']; ?></td>
                                </tr>
                                <tr style="border-bottom: 1px solid var(--border); padding: 0.75rem 0;">
                                    <td style="padding: 0.75rem 0;"><strong>Student ID:</strong></td>
                                    <td style="padding: 0.75rem 0; text-align: right;"><?php echo $student['id']; ?></td>
                                </tr>
                                <tr style="border-bottom: 1px solid var(--border); padding: 0.75rem 0;">
                                    <td style="padding: 0.75rem 0;"><strong>Department:</strong></td>
                                    <td style="padding: 0.75rem 0; text-align: right;"><?php echo $student['dept_name']; ?></td>
                                </tr>
                                <tr style="padding: 0.75rem 0; background: #f0f0f0; border-radius: 8px;">
                                    <td style="padding: 0.75rem; font-weight: 700;"><strong>Amount Due:</strong></td>
                                    <td style="padding: 0.75rem; text-align: right; font-weight: 700; color: var(--primary);">KES <?php echo number_format($student['fee_amount'] ?? 50000, 2); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card-custom">
                            <h5><i class="fas fa-mobile-alt"></i> Pay via M-Pesa</h5>
                            <p style="color: #6c757d; margin-bottom: 1.5rem;">Click the button below to initiate payment. You will receive an M-Pesa prompt on your registered phone number.</p>
                            <a href="../mpesa/pay_fees.php" class="btn btn-custom btn-primary-custom btn-lg" style="width: 100%;">
                                <i class="fas fa-mobile-alt"></i> Pay Now with M-Pesa
                            </a>
                            <p style="color: #6c757d; font-size: 0.85rem; margin-top: 1rem; text-align: center;">
                                <i class="fas fa-info-circle"></i> Safe and secure payment
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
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