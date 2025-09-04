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

// Count tasks by status
$totalTasks = count($tasks);
$completedTasks = 0;
$pendingTasks = 0;

foreach ($tasks as $task) {
    if ($task['status'] === 'completed') {
        $completedTasks++;
    } else {
        $pendingTasks++;
    }
}

// Calculate completion percentage
$completionPercentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TaskFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
        }
        
        .dashboard-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }
        
        .dashboard-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        .btn-primary {
            transition: all 0.3s ease;
            background: linear-gradient(120deg, #4f46e5 0%, #7c3aed 100%);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(79, 70, 229, 0.4);
        }
        
        .task-item {
            transition: all 0.2s ease;
        }
        
        .task-item:hover {
            transform: translateX(5px);
        }
        
        .progress-bar {
            transition: width 1s ease-in-out;
        }
        
        .priority-high { border-left: 4px solid #ef4444; }
        .priority-medium { border-left: 4px solid #f59e0b; }
        .priority-low { border-left: 4px solid #10b981; }
        
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
        }
        
        .status-todo { background-color: #fef3c7; color: #92400e; }
        .status-inprogress { background-color: #dbeafe; color: #1e40af; }
        .status-completed { background-color: #d1fae5; color: #065f46; }
    </style>
</head>
<body class="antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="dashboard.php" class="flex-shrink-0 flex items-center">
                        <i class="fas fa-tasks text-indigo-600 text-2xl"></i>
                        <span class="ml-2 text-xl font-bold text-gray-900">TaskFlow</span>
                    </a>
                    <div class="hidden md:ml-6 md:flex md:space-x-8">
                        <a href="#" class="border-indigo-500 text-gray-900 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Dashboard</a>
                        <!-- <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Calendar</a>
                        <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Teams</a>
                        <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Settings</a> -->
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="ml-3 relative">
                        <div class="relative inline-block text-left">
                            <button type="button" class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" id="user-menu-button">
                                <span class="sr-only">Open user menu</span>
                                <div class="h-8 w-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center">
                                    <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                                </div>
                                <span class="ml-2 text-gray-700"><?php echo $_SESSION['username']; ?></span>
                                <i class="fas fa-chevron-down ml-1 text-gray-400"></i>
                            </button>
                            
                            <div class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden" role="menu" id="user-menu">
                                <div class="py-1" role="none">
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Your Profile</a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Settings</a>
                                    <a href="../public/logout.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Sign out</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Welcome back, <?php echo $_SESSION['username']; ?>!</h1>
            <p class="text-gray-600">Here's what's happening with your tasks today.</p>
        </div>
        
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="dashboard-card p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-indigo-100 text-indigo-600">
                        <i class="fas fa-tasks text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">Total Tasks</h3>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $totalTasks; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-card p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">Completed</h3>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $completedTasks; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-card p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-spinner text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">Pending</h3>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $pendingTasks; ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Progress Section -->
        <div class="dashboard-card p-6 mb-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-medium text-gray-900">Task Completion Progress</h2>
                <span class="text-sm font-medium text-indigo-600"><?php echo $completionPercentage; ?>%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div class="progress-bar bg-indigo-600 h-2.5 rounded-full" style="width: <?php echo $completionPercentage; ?>%"></div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Task Input Section -->
            <div class="lg:col-span-1">
                <div class="dashboard-card p-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">Add New Task</h2>
                    
                    <form method="POST">
                        <div class="mb-4">
                            <input 
                                type="text" 
                                name="task" 
                                placeholder="What needs to be done?" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                required
                            >
                        </div>
                        
                        <button type="submit" class="btn-primary w-full py-2 px-4 rounded-lg text-white font-semibold">
                            <i class="fas fa-plus mr-2"></i> Add Task
                        </button>
                    </form>
                    
                    <!-- Display Edit Task Form when Edit button is clicked -->
                    <?php if (isset($_GET['edit'])): ?>
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Task</h3>
                            <form method="POST">
                                <input type="hidden" name="task_id" value="<?php echo $taskToEdit['id']; ?>" />
                                <div class="mb-4">
                                    <input 
                                        type="text" 
                                        name="task_name" 
                                        value="<?php echo htmlspecialchars($taskToEdit['task']); ?>" 
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        required
                                    >
                                </div>
                                <button type="submit" name="update_task" class="btn-primary w-full py-2 px-4 rounded-lg text-white font-semibold">
                                    <i class="fas fa-save mr-2"></i> Update Task
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Task List Section -->
            <div class="lg:col-span-2">
                <div class="dashboard-card p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-lg font-medium text-gray-900">Your Tasks</h2>
                        <span class="text-sm text-gray-500"><?php echo $totalTasks; ?> tasks</span>
                    </div>
                    
                    <?php if ($totalTasks > 0): ?>
                        <ul class="divide-y divide-gray-200">
                            <?php foreach ($tasks as $task): ?>
                                <li class="task-item py-4 flex justify-between items-center priority-<?php echo $task['priority'] ?? 'medium'; ?> pl-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-5 w-5 mr-3">
                                            <?php if ($task['status'] === 'completed'): ?>
                                                <i class="fas fa-check-circle text-green-500"></i>
                                            <?php else: ?>
                                                <i class="far fa-circle text-gray-400"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <span class="text-sm font-medium text-gray-900 <?php echo $task['status'] === 'completed' ? 'line-through text-gray-500' : ''; ?>">
                                                <?php echo htmlspecialchars($task['task']); ?>
                                            </span>
                                            <div class="flex items-center mt-1">
                                                <span class="status-badge status-<?php echo $task['status']; ?>">
                                                    <?php echo ucfirst($task['status']); ?>
                                                </span>
                                                <?php if (isset($task['due_date'])): ?>
                                                    <span class="ml-2 text-xs text-gray-500">
                                                        <i class="far fa-clock mr-1"></i>
                                                        <?php echo date('M j', strtotime($task['due_date'])); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center space-x-3">
                                        <!-- Mark as Completed -->
                                        <a href="update_status.php?id=<?php echo $task['id']; ?>&status=completed" class="text-green-500 hover:text-green-700" title="Mark as completed">
                                            <i class="fas fa-check"></i>
                                        </a>
                                        
                                        <!-- Edit Task Button -->
                                        <a href="?edit=<?php echo $task['id']; ?>" class="text-blue-500 hover:text-blue-700" title="Edit task">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <!-- Delete Task Button -->
                                        <a href="?delete=<?php echo $task['id']; ?>" class="text-red-500 hover:text-red-700" title="Delete task" onclick="return confirm('Are you sure you want to delete this task?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <i class="fas fa-tasks text-4xl text-gray-300 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No tasks yet</h3>
                            <p class="text-gray-500">Add a new task to get started!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Toggle user dropdown menu
        document.getElementById('user-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('user-menu');
            menu.classList.toggle('hidden');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('user-menu');
            const button = document.getElementById('user-menu-button');
            
            if (!menu.classList.contains('hidden') && !button.contains(event.target) && !menu.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>