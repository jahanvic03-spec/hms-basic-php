<?php
include "db.php";
$message = "";
$message_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
     $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $message_class = "error";
    } else {
        // Check if username exists
        $checkSql = "SELECT id FROM admins WHERE username = ?";
        $stmt = $conn->prepare($checkSql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Username already taken.";
            $message_class = "error";
        } else {
            // Insert new admin with hashed password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insertSql = "INSERT INTO admins (username, email, password) VALUES (?, ?, ?)";
            $insertStmt = $conn->prepare($insertSql);
            $insertStmt->bind_param("sss", $username,$email, $hashed_password);
            if ($insertStmt->execute()) {
                $message = "Admin registered successfully. <a href='admin_login.php'>Login here</a>";
                $message_class = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_class = "error";
            }
        }
    }
}
?>
    

<!DOCTYPE html>
<html>
<head>
    <header class="main-header">
        <div class="logo">
            <h1>Healthcare Hospital</h1>
        </div>
        
    </header>

    <title>Admin Registration</title>
       <link rel="stylesheet" href="styles.css">
    
</head>
<body>

<div class="container">
    <h2>Register New Admin</h2>
    <form method="post" novalidate>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>


         <label>Email:</label><br>
        <div class="email-container">
    <img src="images/image.png" alt="Google Icon" class="g-icon">
    <input type="email" name="email" placeholder="Enter your email" requir

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>
    <?php if (!empty($message)): ?>
        <p class="message <?php echo $message_class; ?>">
            <?php echo $message; ?>
        </p>
    <?php endif; ?>
</div>

</body>
<footer>
        <p>© 2025 Healthcare Hospital. All rights reserved.</p>
    </footer>
</html>



<?php
include "db.php";
$message = "";
$message_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $message_class = "error";
    } else {
        // Check if username exists
        $checkSql = "SELECT id FROM admins WHERE username = ?";
        $stmt = $conn->prepare($checkSql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Username already taken.";
            $message_class = "error";
        } else {
            // Insert new admin with hashed password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insertSql = "INSERT INTO admins (username, password) VALUES (?, ?)";
            $insertStmt = $conn->prepare($insertSql);
            $insertStmt->bind_param("ss", $username, $hashed_password);
            if ($insertStmt->execute()) {
                $message = "Admin registered successfully. <a href='admin_login.php'>Login here</a>";
                $message_class = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_class = "error";
            }
        }
    }
}
?>
    

<!DOCTYPE html>
<html>
<head>
    <header class="main-header">
        <div class="logo">
            <h1>Healthcare Hospital</h1>
        </div>
        
    </header>

    <title>Admin Registration</title>
       <link rel="stylesheet" href="styles.css">
    
</head>
<body>

<div class="container">
    <h2>Register New Admin</h2>
    <form method="post" novalidate>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>
    <?php if (!empty($message)): ?>
        <p class="message <?php echo $message_class; ?>">
            <?php echo $message; ?>
        </p>
    <?php endif; ?>
</div>

</body>
<footer>
        <p>© 2025 Healthcare Hospital. All rights reserved.</p>
    </footer>
</html>