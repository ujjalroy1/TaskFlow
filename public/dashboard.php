<?php
// dashboard.php
session_start();
include_once '../includes/db.php';
include_once '../includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle adding a new task
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['task'])) {
    addTask($_POST['task']);
}

// Handle task deletion
if (isset($_GET['delete'])) {
    deleteTask($_GET['delete']);
}

// Handle task editing (update task name)
if (isset($_GET['edit'])) {
    $taskId = $_GET['edit'];
    $taskToEdit = getTaskById($taskId); // Fetch task data by ID
}

// Handle form submission to update task name
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_task'])) {
    $taskId = $_POST['task_id'];
    $newTaskName = $_POST['task_name'];
    updateTaskName($taskId, $newTaskName); // Update task name in the database
    header("Location: dashboard.php"); // Redirect back to dashboard to refresh the task list
    exit;
}

// Fetch all tasks for display
$tasks = getTasks();

?>

<?php include '../templates/header.php'; ?>

<h1 class="text-2xl mb-4">Welcome, <?php echo $_SESSION['username']; ?>!</h1>

<!-- Add Task Form -->
<form method="POST" class="mb-4">
    <input type="text" name="task" placeholder="Add a new task" class="p-2 border rounded mb-4" required>
    <button type="submit" class="bg-blue-500 text-white p-2 rounded">Add Task</button>
</form>

<h2>Your Tasks</h2>
<ul>
    <?php foreach ($tasks as $task): ?>
        <li class="flex justify-between items-center mb-2">
            <span><?php echo htmlspecialchars($task['task']); ?> - <?php echo ucfirst($task['status']); ?></span>

            <!-- Edit Task Button -->
            <a href="?edit=<?php echo $task['id']; ?>" class="text-yellow-500">Edit</a>

            <!-- Delete Task Button -->
            <a href="?delete=<?php echo $task['id']; ?>" class="text-red-500">Delete</a>

            <!-- Mark as Completed -->
            <a href="update_status.php?id=<?php echo $task['id']; ?>&status=completed" class="text-blue-500">Complete</a>
        </li>
    <?php endforeach; ?>
</ul>

<!-- Display Edit Task Form when Edit button is clicked -->
<?php if (isset($_GET['edit'])): ?>
    <div class="mt-4">
        <h3 class="text-xl">Edit Task</h3>
        <form method="POST">
            <input type="hidden" name="task_id" value="<?php echo $taskToEdit['id']; ?>" />
            <input type="text" name="task_name" value="<?php echo htmlspecialchars($taskToEdit['task']); ?>" class="p-2 border rounded mb-4" required>
            <button type="submit" name="update_task" class="bg-blue-500 text-white p-2 rounded">Update Task</button>
        </form>
    </div>
<?php endif; ?>

<?php include '../templates/footer.php'; ?>
