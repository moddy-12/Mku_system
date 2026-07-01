<?php
session_start();
include("../config/db.php");

if(isset($_POST['send'])){
    $id = $_POST['id'];
    $reply = $_POST['reply'];

    $conn->query("UPDATE helpdesk SET reply='$reply', status='replied' WHERE id='$id'");
}

header("Location: view_messages.php");
exit();