<?php
include "db.php";
session_start();

$message = "";

//  Auto-login if cookie exists
if (isset($_COOKIE["user_email"]) && !isset($_SESSION["user_id"])) {
    $email = $_COOKIE["user_email"];
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["fullname"] = $user["fullname"];
        header("Location: users_services.php");
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            // ✅ Set session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["fullname"] = $user["fullname"];

            // ✅ Set cookie (valid for 7 days)
            // you can store email or fullname — email is safer
            setcookie("user_email", $email, time() + (7 * 24 * 60 * 60), "/");

            header("Location: users_services.php");
            exit();
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "No user found with this email!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <!-- Header Section -->
    <header class="main-header">
        <div class="logo">
            <h1>Healthcare Hospital</h1>
        </div>
        <nav class="nav-links"></nav>
    </header>

    <h2 style="text-align:center;">User Login</h2>

    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post" class="login-form">
        EMAIL:
        <div class="input-group">
            <img src="images/image.png" alt="Google Icon" class="g-icon">
            <input type="email" name="email" placeholder="Enter your email"
                required
                pattern="^[^@\s]+@[^@\s]+\.[^@\s]+$"
                title="Please enter a valid email (e.g. user@example.com)">
        </div>

        PASSWORD:
        <input type="password" name="password" placeholder="Enter your password" required>

        <button type="submit">Login</button>

        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a><br><br>
            Are you an admin? <a href="admin_login.php">Login here</a>
        </div>
    </form>

    <footer>
        <p>© 2025 Healthcare Hospital. All rights reserved.</p>
    </footer>
</body>
</html>
