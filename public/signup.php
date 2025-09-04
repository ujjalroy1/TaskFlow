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

<?php include '../templates/header.php'; ?>

<h1 class="text-2xl mb-4">Sign Up</h1>

<!-- Display errors if any -->
<?php if (!empty($errors)): ?>
    <div class="bg-red-500 text-white p-4 mb-4">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" class="max-w-sm mx-auto">
    <input type="text" name="username" placeholder="Username" class="p-2 border rounded mb-4" required>
    <input type="email" name="email" placeholder="Email" class="p-2 border rounded mb-4" required>
    <input type="password" name="password" placeholder="Password" class="p-2 border rounded mb-4" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" class="p-2 border rounded mb-4" required>
    <button type="submit" class="bg-blue-500 text-white p-2 rounded w-full">Sign Up</button>
</form>

<?php include '../templates/footer.php'; ?>
