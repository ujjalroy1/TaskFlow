<?php
// signup.php
session_start();
include_once '../includes/db.php';
include_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];  // Changed 'name' to 'username'
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    $errors = [];

    // Check if fields are empty
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = "All fields are required!";
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format!";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $errors[] = "Email already exists!";
        }
    }

    // Check if username already exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->rowCount() > 0) {
        $errors[] = "Username already exists!";
    }

    // Password and confirm password match
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match!";
    }

    // If there are no errors, proceed with registration
    if (empty($errors)) {
        // Hash the password
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Insert user into the database
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");  // Changed 'name' to 'username'
        if ($stmt->execute([$username, $email, $passwordHash])) {
            $_SESSION['username'] = $username;
            $_SESSION['user_id'] = $pdo->lastInsertId(); // Get the last inserted user ID
            header("Location: dashboard.php");
            exit;
        } else {
            $errors[] = "An error occurred while registering!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - TaskFlow</title>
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
        
        .signup-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .signup-card:hover {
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
        
        .password-strength {
            height: 5px;
            border-radius: 3px;
            transition: all 0.3s ease;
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
                        <a href="login.php" class="relative inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-indigo-600 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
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
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">Join Thousands of Productive Users</h2>
                            
                            <div class="space-y-6">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900">Organize Tasks Effortlessly</h3>
                                        <p class="mt-1 text-gray-600">Create, categorize, and prioritize your tasks with our intuitive interface.</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900">Collaborate with Your Team</h3>
                                        <p class="mt-1 text-gray-600">Work together by assigning tasks and tracking progress in real-time.</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900">Track Your Progress</h3>
                                        <p class="mt-1 text-gray-600">Visualize your productivity with charts and analytics to stay motivated.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Signup Form -->
                <div class="w-full md:w-1/2">
                    <div class="signup-card p-8 md:p-10">
                        <div class="text-center mb-8">
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">Create Account</h1>
                            <p class="text-gray-600">Sign up to start managing your tasks efficiently</p>
                        </div>
                        
                        <!-- Display errors if any -->
                        <?php if (!empty($errors)): ?>
                            <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-lg border border-red-200">
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    <span class="font-semibold">Please fix the following errors:</span>
                                </div>
                                <ul class="list-disc pl-5">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" id="signupForm">
                            <div class="mb-6 relative">
                                <input 
                                    type="text" 
                                    name="username" 
                                    id="username"
                                    placeholder=" "
                                    class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    required
                                    value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                                >
                                <label for="username" class="floating-label absolute left-4 top-3 text-gray-500 pointer-events-none">Username</label>
                                <div class="absolute right-3 top-3 text-gray-400">
                                    <i class="fas fa-user"></i>
                                </div>
                            </div>
                            
                            <div class="mb-6 relative">
                                <input 
                                    type="email" 
                                    name="email" 
                                    id="email"
                                    placeholder=" "
                                    class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    required
                                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                >
                                <label for="email" class="floating-label absolute left-4 top-3 text-gray-500 pointer-events-none">Email Address</label>
                                <div class="absolute right-3 top-3 text-gray-400">
                                    <i class="fas fa-envelope"></i>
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
                                
                                <div class="mt-2">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-500">Password strength</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-1.5">
                                        <div id="password-strength-bar" class="password-strength h-1.5 rounded-full" style="width: 0%"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-6 relative">
                                <input 
                                    type="password" 
                                    name="confirm_password" 
                                    id="confirm_password"
                                    placeholder=" "
                                    class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    required
                                >
                                <label for="confirm_password" class="floating-label absolute left-4 top-3 text-gray-500 pointer-events-none">Confirm Password</label>
                                <div class="absolute right-3 top-3 text-gray-400">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <div id="password-match" class="mt-1 text-xs hidden"></div>
                            </div>
                            
                            <div class="mb-6 flex items-center">
                                <input 
                                    type="checkbox" 
                                    id="terms" 
                                    name="terms"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                    required
                                >
                                <label for="terms" class="ml-2 block text-sm text-gray-700">
                                    I agree to the <a href="#" class="text-indigo-600 hover:text-indigo-500">Terms of Service</a> and <a href="#" class="text-indigo-600 hover:text-indigo-500">Privacy Policy</a>
                                </label>
                            </div>
                            
                            <button type="submit" class="btn-primary w-full py-3 px-4 rounded-lg text-white font-semibold shadow-md">
                                <i class="fas fa-user-plus mr-2"></i> Create Account
                            </button>
                        </form>
                        
                        <div class="mt-6 text-center">
                            <p class="text-gray-600">Already have an account? 
                                <a href="login.php" class="text-indigo-600 font-semibold hover:text-indigo-500">Log in</a>
                            </p>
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
        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('password-strength-bar');
            let strength = 0;
            
            if (password.length > 0) strength += 20;
            if (password.length >= 8) strength += 20;
            if (/[A-Z]/.test(password)) strength += 20;
            if (/[0-9]/.test(password)) strength += 20;
            if (/[^A-Za-z0-9]/.test(password)) strength += 20;
            
            // Update strength bar
            strengthBar.style.width = strength + '%';
            
            // Update color
            if (strength < 40) {
                strengthBar.style.backgroundColor = '#ef4444'; // red
            } else if (strength < 80) {
                strengthBar.style.backgroundColor = '#f59e0b'; // amber
            } else {
                strengthBar.style.backgroundColor = '#10b981'; // green
            }
        });
        
        // Password match validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            const matchIndicator = document.getElementById('password-match');
            
            if (confirmPassword.length === 0) {
                matchIndicator.classList.add('hidden');
                return;
            }
            
            if (password === confirmPassword) {
                matchIndicator.textContent = 'Passwords match!';
                matchIndicator.classList.remove('hidden', 'text-red-600');
                matchIndicator.classList.add('text-green-600');
            } else {
                matchIndicator.textContent = 'Passwords do not match!';
                matchIndicator.classList.remove('hidden', 'text-green-600');
                matchIndicator.classList.add('text-red-600');
            }
        });
        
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