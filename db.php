<?php
$hostname = "localhost";
$username = "root"; 
$pwd = "";          
$dbname = "school";

$conn = new mysqli($hostname, $username, $pwd, $dbname);

if ($conn->connect_error) {
    die("连接失败: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>