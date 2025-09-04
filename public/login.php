<?php
session_start();
include_once '../includes/db.php';
include_once '../includes/functions.php'; // Include the functions file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username_or_email = $_POST['username_or_email'];
    $password = $_POST['password'];

    // Validate input and login user
    if (loginUser($username_or_email, $password)) {
        header("Location: dashboard.php");
        exit;
    } else {
        $error_message = "Invalid login credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TaskFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .login-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .login-card:hover {
            box-shadow: 0 20px 50px -10px rgba(0, 0, 0, 0.15);
        }
        
        .btn-primary {
            transition: all 0.3s ease;
            background: linear-gradient(120deg, #4f46e5 0%, #7c3aed 100%);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(79, 70, 229, 0.4);
        }
        
        .input-field:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }
        
        .floating-label {
            transition: all 0.2s ease;
        }
        
        .input-field:focus + .floating-label,
        .input-field:not(:placeholder-shown) + .floating-label {
            transform: translateY(-24px) translateX(-10px) scale(0.85);
            background: white;
            padding: 0 8px;
            color: #4f46e5;
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="index.php" class="flex-shrink-0 flex items-center">
                        <i class="fas fa-tasks text-indigo-600 text-2xl"></i>
                        <span class="ml-2 text-xl font-bold text-gray-900">TaskFlow</span>
                    </a>
                </div>
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <a href="signup.php" class="relative inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-indigo-600 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="fas fa-user-plus mr-2"></i> Sign Up
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-5xl mx-auto">
            <div class="flex flex-col md:flex-row items-center">
                <!-- Left Column - Illustration -->
                <div class="w-full md:w-1/2 mb-10 md:mb-0 md:pr-10">
                    <div class="relative">
                        <div class="absolute top-0 left-0 w-64 h-64 bg-indigo-100 rounded-full opacity-50 animate-float"></div>
                        <div class="absolute bottom-0 right-0 w-48 h-48 bg-purple-100 rounded-full opacity-50 animate-float" style="animation-delay: 2s;"></div>
                        
                        <div class="relative z-10 p-8">
                            <div class="bg-white p-6 rounded-xl shadow-md mb-6 transform rotate-3">
                                <div class="flex items-center mb-3">
                                    <div class="h-4 w-4 rounded-full border-2 border-indigo-300"></div>
                                    <span class="ml-3 text-sm font-medium text-gray-800">Design Homepage</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">In Progress</span>
                                    <span class="ml-2 text-xs text-gray-500">Due tomorrow</span>
                                </div>
                            </div>
                            
                            <div class="bg-white p-6 rounded-xl shadow-md mb-6 transform -rotate-2 ml-8">
                                <div class="flex items-center mb-3">
                                    <div class="h-4 w-4 rounded-full border-2 border-green-300"></div>
                                    <span class="ml-3 text-sm font-medium text-gray-800">Write Documentation</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Completed</span>
                                    <span class="ml-2 text-xs text-gray-500">Done</span>
                                </div>
                            </div>
                            
                            <div class="bg-white p-6 rounded-xl shadow-md transform rotate-3">
                                <div class="flex items-center mb-3">
                                    <div class="h-4 w-4 rounded-full border-2 border-red-300"></div>
                                    <span class="ml-3 text-sm font-medium text-gray-800">Fix Critical Bug</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">High Priority</span>
                                    <span class="ml-2 text-xs text-red-500">Overdue</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Login Form -->
                <div class="w-full md:w-1/2">
                    <div class="login-card p-8 md:p-10">
                        <div class="text-center mb-8">
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome Back</h1>
                            <p class="text-gray-600">Sign in to continue to your TaskFlow account</p>
                        </div>
                        
                        <?php if (isset($error_message)): ?>
                            <div class="mb-6 p-3 bg-red-50 text-red-700 rounded-lg flex items-center">
                                <i class="fas fa-exclamation-circle mr-3"></i>
                                <span><?php echo $error_message; ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-6 relative">
                                <input 
                                    type="text" 
                                    name="username_or_email" 
                                    id="username_or_email"
                                    placeholder=" "
                                    class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    required
                                >
                                <label for="username_or_email" class="floating-label absolute left-4 top-3 text-gray-500 pointer-events-none">Username or Email</label>
                                <div class="absolute right-3 top-3 text-gray-400">
                                    <i class="fas fa-user"></i>
                                </div>
                            </div>
                            
                            <div class="mb-6 relative">
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="password"
                                    placeholder=" "
                                    class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    required
                                >
                                <label for="password" class="floating-label absolute left-4 top-3 text-gray-500 pointer-events-none">Password</label>
                                <div class="absolute right-3 top-3 text-gray-400">
                                    <i class="fas fa-lock"></i>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-center">
                                    <input 
                                        type="checkbox" 
                                        id="remember_me" 
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                    >
                                    <label for="remember_me" class="ml-2 block text-sm text-gray-700">Remember me</label>
                                </div>
                                
                                <a href="#" class="text-sm text-indigo-600 hover:text-indigo-500">Forgot password?</a>
                            </div>
                            
                            <button type="submit" class="btn-primary w-full py-3 px-4 rounded-lg text-white font-semibold shadow-md">
                                <i class="fas fa-sign-in-alt mr-2"></i> Login
                            </button>
                        </form>
                        
                        <div class="mt-6 text-center">
                            <p class="text-gray-600">Don't have an account? 
                                <a href="signup.php" class="text-indigo-600 font-semibold hover:text-indigo-500">Sign up</a>
                            </p>
                        </div>
                        
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <p class="text-center text-gray-500 text-sm">Or continue with</p>
                            <div class="mt-4 flex justify-center space-x-4">
                                <button class="p-2 border border-gray-300 rounded-full text-gray-500 hover:text-gray-700 hover:border-gray-400">
                                    <i class="fab fa-google"></i>
                                </button>
                                <button class="p-2 border border-gray-300 rounded-full text-gray-500 hover:text-gray-700 hover:border-gray-400">
                                    <i class="fab fa-facebook-f"></i>
                                </button>
                                <button class="p-2 border border-gray-300 rounded-full text-gray-500 hover:text-gray-700 hover:border-gray-400">
                                    <i class="fab fa-twitter"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center mb-4 md:mb-0">
                    <i class="fas fa-tasks text-white text-2xl"></i>
                    <span class="ml-2 text-xl font-bold">TaskFlow</span>
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-300 hover:text-white">Terms</a>
                    <a href="#" class="text-gray-300 hover:text-white">Privacy</a>
                    <a href="#" class="text-gray-300 hover:text-white">Contact</a>
                </div>
            </div>
            <div class="mt-6 text-center text-gray-400 text-sm">
                &copy; 2023 TaskFlow. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        // Simple animation for input fields
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.input-field');
            
            inputs.forEach(input => {
                // Check if input has value on page load (useful if browser autofills)
                if (input.value) {
                    input.classList.add('has-value');
                }
                
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    if (!this.value) {
                        this.parentElement.classList.remove('focused');
                    }
                });
            });
        });
    </script>
</body>
</html>