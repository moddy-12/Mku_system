<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../auth/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Get student info
$student = $conn->query("SELECT * FROM students WHERE id='$student_id'")->fetch_assoc();

// ✅ Check if approved
if($student['status'] != 'approved'){
    die("<p style='color:red;'>Your registration is pending approval by admin. You cannot register for units yet.</p><a href='student_dashboard.php'>Back to Dashboard</a>");
}

// ✅ Check if fee is paid
if($student['fee_status'] != 'paid'){
    die("<p style='color:red;'>You need to pay your fees before registering for units.</p><a href='student_dashboard.php'>Back to Dashboard</a>");
}

// Fetch courses for department
$department_id = $student['department_id'];
$courses = $conn->query("SELECT * FROM courses WHERE department_id='$department_id'");

// Handle submission
if(isset($_POST['register'])){
    $selected_courses = $_POST['courses'] ?? [];
    
    foreach($selected_courses as $course_id){
        // Avoid duplicate registration
        $exists = $conn->query("SELECT * FROM student_courses WHERE student_id='$student_id' AND course_id='$course_id'");
        if($exists->num_rows == 0){
            $conn->query("INSERT INTO student_courses (student_id, course_id) VALUES ('$student_id','$course_id')");
        }
    }
    $success = "Courses registered successfully!";
}
?>