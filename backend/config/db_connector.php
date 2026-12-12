<?php
//$backupHost = "localhost";
$host = "mariadb"; // Service name from the container
$user = "root";
$pass = "lectureRoot";
$db = "CN5006_Library";

// Create database connection
$conn = new mysqli($host, $user, $pass, $db); 
if ($conn->connect_error){
    die ("Connection Failed: " . $conn->connect_error);
}