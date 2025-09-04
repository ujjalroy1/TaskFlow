<?php
// functions.php

// Register user
function registerUser($username, $password) {
    global $pdo;
    $passwordHash = password_hash($password, PASSWORD_DEFAULT); // Hash password
    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $passwordHash]);
}

// Login user
// functions.php
function loginUser($username_or_email, $password) {
    global $pdo;

    // Check if the input is an email or a username
    if (filter_var($username_or_email, FILTER_VALIDATE_EMAIL)) {
        // It's an email, check in the email column
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    } else {
        // It's a username, check in the username column
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    }

    $stmt->execute([$username_or_email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Start session and store user info
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        return true;
    }
    return false;
}


// Add task
function addTask($task) {
    global $pdo;
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("INSERT INTO tasks (user_id, task) VALUES (?, ?)");
    $stmt->execute([$user_id, $task]);
}

// Get tasks
function getTasks() {
    global $pdo;
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Update task status
function updateTaskStatus($task_id, $status) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
    $stmt->execute([$status, $task_id]);
}

// Delete task
function deleteTask($task_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->execute([$task_id]);
}

// Update task name in the database
// functions.php

// Function to get a task by its ID
function getTaskById($taskId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->execute([$taskId]);
    return $stmt->fetch(); // Returns the task data
}

// Function to update task name
function updateTaskName($taskId, $newTaskName) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE tasks SET task = ? WHERE id = ?");
    $stmt->execute([$newTaskName, $taskId]);
}

// Other functions like getTasks, addTask, deleteTask etc.


?>
