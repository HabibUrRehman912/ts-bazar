<?php

if(!isset($_SESSION)){
    session_start();
    ob_start();
}


$servername = "localhost";
$username = "u203607521_l23r2fs34r3";
$password = "^xacr/Wxwv7LFR@#$%QWEF";
$dbname = "u203607521_new_tatkal";


// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

// ✅ Set timezone to India (IST)
$conn->query("SET time_zone = '+05:30'");
?>
