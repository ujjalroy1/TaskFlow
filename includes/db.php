<?php
// db.php

$host = 'localhost';  // Use your host if it's different
$dbname = 'task_manager';
$username = 'root';   // MySQL username
$password = '';       // MySQL password

try {
    // Create PDO instance for DB connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // For error handling
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
