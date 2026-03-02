<?php
 
$servername = "localhost";
$username = "u203607521_l23r2fs34r3";
$password = "^xacr/Wxwv7LFR@#$%QWEF";
$dbname = "u203607521_new_tatkal";





try {
    $conn = new PDO(
        "mysql:host=".$servername.";dbname=".$dbname.";charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}