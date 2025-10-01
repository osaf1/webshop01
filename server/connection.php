<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "php_project";  // make sure this matches what phpMyAdmin shows at top

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
