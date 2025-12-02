<?php
$host = "localhost";
$user = "root";
$pass = "9437";              
$db   = "wizarddb";     

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database холбогдсонгүй: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");  
?>