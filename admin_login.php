<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $admin = $result->fetch_assoc();

            // Verify password using password_verify()
            if (password_verify($password, $admin['password'])) {
                // Password correct: set session and redirect
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
               header("Location: services.php");
                exit();
            } else {
                $message = "Invalid password.";
            }
        } else {
            $message = "Admin not found.";
        }
    } else {
        $message = "Database error: " . $conn->error;
    }
}
?>
    <header class="main-header">
        <div class="logo">
            <h1>Healthcare Hospital</h1>
        </div>
        
    </header>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
     <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
    <h2>Admin Login</h2>
    <form method="post" novalidate>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login</button>
    </form>
    <?php if ($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
</div>
<div class="register-link">
            Don't have an account? <a href="admin_register.php">Register here</a><br><br>
    </div>
</body>
<footer>
        <p>© 2025 Healthcare Hospital. All rights reserved.</p>
    </footer>
 
</html>
