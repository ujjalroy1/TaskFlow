<?php
// update_status.php
session_start();
include_once '../includes/db.php';
include_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id']) || !isset($_GET['status'])) {
    header("Location: login.php");
    exit;
}

updateTaskStatus($_GET['id'], $_GET['status']);
header("Location: dashboard.php");
?>
