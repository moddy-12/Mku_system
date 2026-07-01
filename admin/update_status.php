<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

if(isset($_GET['id']) && isset($_GET['action'])){
    $id = $_GET['id'];
    $action = $_GET['action'];

    if($action == 'approve'){
        $status = 'approved';
    } elseif($action == 'reject'){
        $status = 'rejected';
    }

    $conn->query("UPDATE students SET status='$status' WHERE id='$id'");
}

header("Location: view_students.php");
exit();