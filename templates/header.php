<?php 
// Start session only if it's not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <nav class="bg-gray-800 text-white p-4">
        <ul class="flex">
            <li class="mr-4"><a href="dashboard.php">Dashboard</a></li>

            <!-- Conditionally display the Logout button if the user is logged in -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <li class="mr-4"><a href="logout.php">Logout</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="container mx-auto p-4">
