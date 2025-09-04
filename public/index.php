<?php
// index.php
session_start();

// If user is logged in, redirect to the dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Modern Task Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .hero-gradient {
            background: linear-gradient(120deg, #4f46e5 0%, #7c3aed 100%);
        }
        
        .feature-card {
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .cta-button {
            transition: all 0.3s ease;
        }
        
        .cta-button:hover {
            transform: scale(1.05);
        }
        
        .task-animation {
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
                    <div class="flex-shrink-0 flex items-center">
                        <i class="fas fa-tasks text-indigo-600 text-2xl"></i>
                        <span class="ml-2 text-xl font-bold text-gray-900">TaskFlow</span>
                    </div>
                    <div class="hidden md:ml-6 md:flex md:space-x-8">
                        <a href="#" class="border-indigo-500 text-gray-900 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Home</a>
                        <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Features</a>
                        <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Pricing</a>
                        <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">About</a>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <a href="login.php" class="relative inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-gradient text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2 text-center lg:text-left">
                    <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight">Organize Your Tasks, Simplify Your Life</h1>
                    <p class="mt-5 text-xl text-indigo-100">TaskFlow helps you manage your projects and tasks efficiently so you can focus on what matters most.</p>
                    <div class="mt-8 flex flex-col sm:flex-row sm:justify-center lg:justify-start space-y-4 sm:space-y-0 sm:space-x-4">
                        <a href="signup.php" class="cta-button inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-indigo-600 bg-white hover:bg-indigo-50">
                            Get Started Free
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                        <a href="#" class="cta-button inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-500 bg-opacity-20 hover:bg-opacity-30">
                            <i class="fas fa-play-circle mr-2"></i> Watch Demo
                        </a>
                    </div>
                </div>
                <div class="lg:w-1/2 mt-10 lg:mt-0 flex justify-center">
                    <div class="relative w-80 h-80 bg-white bg-opacity-10 rounded-2xl p-6 task-animation">
                        <div class="absolute top-6 left-6 right-6 bg-white rounded-lg shadow-md p-4 transform rotate-2">
                            <div class="flex items-center">
                                <div class="h-4 w-4 rounded-full border-2 border-indigo-300"></div>
                                <span class="ml-3 text-sm font-medium text-gray-800">Design Homepage</span>
                            </div>
                            <div class="mt-2 flex items-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">In Progress</span>
                                <span class="ml-2 text-xs text-gray-500">Due tomorrow</span>
                            </div>
                        </div>
                        <div class="absolute top-24 left-10 right-10 bg-white rounded-lg shadow-md p-4 transform -rotate-1">
                            <div class="flex items-center">
                                <div class="h-4 w-4 rounded-full border-2 border-green-300"></div>
                                <span class="ml-3 text-sm font-medium text-gray-800">Write Documentation</span>
                            </div>
                            <div class="mt-2 flex items-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Completed</span>
                                <span class="ml-2 text-xs text-gray-500">Done</span>
                            </div>
                        </div>
                        <div class="absolute bottom-20 left-14 right-8 bg-white rounded-lg shadow-md p-4 transform rotate-3">
                            <div class="flex items-center">
                                <div class="h-4 w-4 rounded-full border-2 border-red-300"></div>
                                <span class="ml-3 text-sm font-medium text-gray-800">Fix Critical Bug</span>
                            </div>
                            <div class="mt-2 flex items-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">High Priority</span>
                                <span class="ml-2 text-xs text-red-500">Overdue</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-base font-semibold text-indigo-600 tracking-wide uppercase">Features</h2>
                <p class="mt-2 text-3xl font-extrabold text-gray-900 sm:text-4xl">Everything you need to manage tasks</p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">TaskFlow provides all the tools you need to organize, prioritize, and complete your tasks efficiently.</p>
            </div>

            <div class="mt-16">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                    <!-- Feature 1 -->
                    <div class="feature-card bg-gray-50 rounded-lg p-6">
                        <div class="inline-flex items-center justify-center h-12 w-12 rounded-md bg-indigo-100 text-indigo-600">
                            <i class="fas fa-list-check text-xl"></i>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Task Organization</h3>
                        <p class="mt-2 text-base text-gray-500">Easily create, categorize, and prioritize tasks with our intuitive interface.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="feature-card bg-gray-50 rounded-lg p-6">
                        <div class="inline-flex items-center justify-center h-12 w-12 rounded-md bg-indigo-100 text-indigo-600">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Team Collaboration</h3>
                        <p class="mt-2 text-base text-gray-500">Work together with your team by assigning tasks and tracking progress.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="feature-card bg-gray-50 rounded-lg p-6">
                        <div class="inline-flex items-center justify-center h-12 w-12 rounded-md bg-indigo-100 text-indigo-600">
                            <i class="fas fa-bell text-xl"></i>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Smart Reminders</h3>
                        <p class="mt-2 text-base text-gray-500">Never miss a deadline with customizable notifications and reminders.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="feature-card bg-gray-50 rounded-lg p-6">
                        <div class="inline-flex items-center justify-center h-12 w-12 rounded-md bg-indigo-100 text-indigo-600">
                            <i class="fas fa-chart-pie text-xl"></i>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Progress Tracking</h3>
                        <p class="mt-2 text-base text-gray-500">Visualize your progress with charts and analytics to stay motivated.</p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="feature-card bg-gray-50 rounded-lg p-6">
                        <div class="inline-flex items-center justify-center h-12 w-12 rounded-md bg-indigo-100 text-indigo-600">
                            <i class="fas fa-mobile-alt text-xl"></i>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Mobile Access</h3>
                        <p class="mt-2 text-base text-gray-500">Manage your tasks on the go with our mobile-friendly interface.</p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="feature-card bg-gray-50 rounded-lg p-6">
                        <div class="inline-flex items-center justify-center h-12 w-12 rounded-md bg-indigo-100 text-indigo-600">
                            <i class="fas fa-shield-alt text-xl"></i>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Secure & Private</h3>
                        <p class="mt-2 text-base text-gray-500">Your data is encrypted and secure with our enterprise-grade security.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-indigo-700">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8 lg:flex lg:items-center lg:justify-between">
            <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                <span class="block">Ready to get organized?</span>
                <span class="block text-indigo-200">Start using TaskFlow today.</span>
            </h2>
            <div class="mt-8 flex lg:mt-0 lg:flex-shrink-0">
                <div class="inline-flex rounded-md shadow">
                    <a href="signup.php" class="cta-button inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-indigo-600 bg-white hover:bg-indigo-50">
                        Get started
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
                <div class="ml-3 inline-flex rounded-md shadow">
                    <a href="login.php" class="cta-button inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-500 bg-opacity-20 hover:bg-opacity-30">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8">
            <div class="xl:grid xl:grid-cols-3 xl:gap-8">
                <div class="xl:col-span-1">
                    <div class="flex items-center">
                        <i class="fas fa-tasks text-white text-2xl"></i>
                        <span class="ml-2 text-xl font-bold text-white">TaskFlow</span>
                    </div>
                    <p class="mt-4 text-base text-gray-300">The modern way to manage tasks and boost productivity.</p>
                </div>
                <div class="mt-12 grid grid-cols-2 gap-8 xl:mt-0 xl:col-span-2">
                    <div class="md:grid md:grid-cols-2 md:gap-8">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-300 tracking-wider uppercase">Solutions</h3>
                            <ul class="mt-4 space-y-4">
                                <li><a href="#" class="text-base text-gray-400 hover:text-white">Task Management</a></li>
                                <li><a href="#" class="text-base text-gray-400 hover:text-white">Team Collaboration</a></li>
                                <li><a href="#" class="text-base text-gray-400 hover:text-white">Project Planning</a></li>
                            </ul>
                        </div>
                        <div class="mt-12 md:mt-0">
                            <h3 class="text-sm font-semibold text-gray-300 tracking-wider uppercase">Support</h3>
                            <ul class="mt-4 space-y-4">
                                <li><a href="#" class="text-base text-gray-400 hover:text-white">Help Center</a></li>
                                <li><a href="#" class="text-base text-gray-400 hover:text-white">Documentation</a></li>
                                <li><a href="#" class="text-base text-gray-400 hover:text-white">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="md:grid md:grid-cols-2 md:gap-8">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-300 tracking-wider uppercase">Company</h3>
                            <ul class="mt-4 space-y-4">
                                <li><a href="#" class="text-base text-gray-400 hover:text-white">About</a></li>
                                <li><a href="#" class="text-base text-gray-400 hover:text-white">Blog</a></li>
                                <li><a href="#" class="text-base text-gray-400 hover:text-white">Careers</a></li>
                            </ul>
                        </div>
                        <div class="mt-12 md:mt-0">
                            <h3 class="text-sm font-semibold text-gray-300 tracking-wider uppercase">Legal</h3>
                            <ul class="mt-4 space-y-4">
                                <li><a href="#" class="text-base text-gray-400 hover:text-white">Privacy</a></li>
                                <li><a href="#" class="text-base text-gray-400 hover:text-white">Terms of Service</a></li>
                                <li><a href="#" class="text-base text-gray-400 hover:text-white">Security</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-12 border-t border-gray-700 pt-8">
                <p class="text-base text-gray-400 text-center">&copy; 2023 TaskFlow. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>