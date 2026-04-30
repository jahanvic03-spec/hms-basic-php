<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];


    //  Email Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = " Invalid email format!";
    }
    //  Password Validation
    elseif (strlen($password) < 8) {
        $message = " Password must be at least 8 characters long!";
    } 
    elseif (!preg_match("/[A-Z]/", $password)) {
        $message = " Password must contain at least one uppercase letter!";
    } 
    elseif (!preg_match("/[a-z]/", $password)) {
        $message = " Password must contain at least one lowercase letter!";
    } 
    elseif (!preg_match("/[0-9]/", $password)) {
        $message = " Password must contain at least one number!";
    } 
    elseif (!preg_match("/[\W_]/", $password)) {
        $message = " Password must contain at least one special character (e.g. @, #, $, %)!";
    } 
    else {
        // Hash password and insert into database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO admins (username, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die("SQL Prepare Failed: " . $conn->error);
        }

        $stmt->bind_param("sss", $fullname, $email, $hashed_password);

        if ($stmt->execute()) {
            $message = "Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $message = " Error: " . $stmt->error;
        }

        $stmt->close();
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
    <title>User Registration</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Register</h2>
    <form method="post">
        <label>Full Name:</label><br>
        <input type="text" name="fullname" required><br><br>


        <label>Email:</label><br>
        <div class="email-container">
    <img src="images/image.png" alt="Google Icon" class="g-icon">
    <input type="email" name="email" placeholder="Enter your email" required>
       

        <label>Password:</label><br>
        <input type="password" name="password" required><br>
        <small>
            Password must include:
            <ul>
                <li>At least 8 characters</li>
                <li>One uppercase letter</li>
                <li>One lowercase letter</li>
                <li>One number</li>
                <li>One special character</li>
            </ul>
        </small><br>

        <button type="submit">Register</button>
    </form>
    <p style="color:green;"><?php echo $message; ?></p>
</body>
<footer>
    <p>© 2025 Healthcare Hospital. All rights reserved.</p>
</footer>
</html>




