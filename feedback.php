
<?php
include "db.php";

$message = "";
$message_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $feedback = trim($_POST["feedback"]);

    // Basic validation
    if (empty($fullname) || empty($email) || empty($feedback)) {
        $message = "Please fill in all fields.";
        $message_class = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $message_class = "error";
    } else {
        $sql = "INSERT INTO feedback (fullname, email, message) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $fullname, $email, $feedback);

        if ($stmt->execute()) {
            $message = "Thank you for your feedback!";
            $message_class = "success";
        } else {
            $message = "Error: " . $conn->error;
            $message_class = "error";
        }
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
    <title>User Feedback</title>
   <link rel="stylesheet" href="styles.css">
  
</head>
</head>
<body>

<div class="container">
    <a href="logout.php" class="logout-link">Logout</a>
    <a href="login.php" class="login-link">Login</a>
    <h2>Feedback Form</h2>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo $message_class; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <label for="fullname">Full Name:</label>
        <input type="text" id="fullname" name="fullname" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="feedback">Feedback:</label>
        <textarea id="feedback" name="feedback" rows="5" required></textarea>

        <button type="submit">Submit Feedback</button>
    </form>
</div>

</body>
<footer>
        <p>© 2025 Healthcare Hospital. All rights reserved.</p>
    </footer>

</html>
