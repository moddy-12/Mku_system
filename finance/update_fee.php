<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'finance'){
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id'];

$conn->query("UPDATE students SET fee_status='paid' WHERE id='$id'");

header("Location: manage_fee.php");
exit();