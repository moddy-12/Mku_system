<?php
include("../config/db.php");

if (isset($_GET['department_id'])) {

    $dept_id = $_GET['department_id'];

    $result = $conn->query("SELECT * FROM courses WHERE department_id = '$dept_id'");

    echo "<option value=''>-- Select Course --</option>";

    while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['id']}'>{$row['name']}</option>";
    }
}
?>