<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../auth/login.php");
    exit();
}
$student_name = htmlspecialchars($_SESSION['user_name']);
header("X-Frame-Options: DENY");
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
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.05);
    padding: 1.6rem;
}

.dashboard-card h2 {
    font-size: 1.9rem;
    font-weight: 700;
    color: #1e293b;
}

.dashboard-card p {
    color: #334155;
    margin-bottom: 1.3rem;
}

.dashboard-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.dashboard-links li {
    margin-bottom: 0.8rem;
}

.dashboard-links a {
    display: inline-block;
    color: #1e40af;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid #c7d2fe;
    border-radius: 8px;
    padding: 0.55rem 0.9rem;
    transition: all 0.2s ease;
}

.dashboard-links a:hover {
    background: #e0e7ff;
    border-color: #93c5fd;
    color: #1e3a8a;
}

.logout-btn {
    margin-top: 1.2rem;
}

.logout-btn a {
    display: inline-block;
    background: #ef4444;
    color: #fff;
    border: 0;
    border-radius: 8px;
    padding: 0.6rem 1rem;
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
            <h2><i class="fas fa-user-graduate"></i> Student Dashboard</h2>
            <p>Welcome back, <strong><?php echo $student_name; ?></strong></p>
            <ul class="dashboard-links">
                <li><a href="../student/registration.php">Register for Courses</a></li>
                <li><a href="../student/view_courses.php">View Courses</a></li>
                <li><a href="../student/help_desk.php">Help Desk</a></li>
            </ul>
            <div class="logout-btn">
                <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>