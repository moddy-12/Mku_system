<?php
include("config/db.php");

$name = "Super Admin";
$email = "admin@mku.com";
$password = password_hash("123456", PASSWORD_DEFAULT);

$conn->query("INSERT INTO hods (name,email,password,department_id) VALUES ('$name','$email','$password',NULL)");

echo "Admin created!";
?>