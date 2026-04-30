<?php
include "db.php"; // Connect to DB
session_start();

// 🧠 Check if user is logged in via session or cookie
if (!isset($_SESSION["user_id"]) && !isset($_COOKIE["user_email"])) {
    header("Location: login.php");
    exit();
}

// ✅ Use session data if available, else use cookie data (compatible with older PHP)
if (isset($_SESSION["fullname"])) {
    $user_email = $_SESSION["fullname"];
} elseif (isset($_COOKIE["user_email"])) {
    $user_email = $_COOKIE["user_email"];
} else {
    $user_email = "Guest";
}

// Fetch all doctors
$sql = "SELECT doctor_name, specialty, degree FROM doctors ORDER BY doctor_name ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Our Doctors - Healthcare Hospital</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <!-- Header Section -->
    <header class="main-header">
        <div class="logo">
            <h1>Healthcare Hospital</h1>
        </div>
        <div class="user-info">
            <p>Welcome, <strong><?php echo htmlspecialchars($user_email); ?></strong></p>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <!-- About Section -->
    <section class="about">
        <h2>About Us</h2>
        <p>
            Healthcare Hospital has been serving our community for over 20 years.
            We offer advanced medical treatments, modern facilities, and a team of 
            experienced doctors dedicated to providing the best care possible.
        </p>
    </section>

    <!-- Doctors Section -->
    <h1>Meet Our Doctors</h1>

    <div class="doctors-container">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="doctor-card">
                    <h3><?php echo htmlspecialchars($row['doctor_name']); ?></h3>
                    <p class="specialty"><?php echo htmlspecialchars($row['specialty']); ?></p>
                    <p class="degree"><?php echo htmlspecialchars($row['degree']); ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; color:red;">No doctors available at the moment.</p>
        <?php endif; ?>
    </div>

    <!-- Appointment & Feedback Links -->
    <div class="links-container" style="text-align:center; margin-top:20px;">
        <a href="patient_appointment.php" class="appointment-link">📅 Book an Appointment</a> |
        <a href="feedback.php" class="feedback-link">💬 Give Feedback</a>
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2025 Healthcare Hospital. All rights reserved.</p>
    </footer>

</body>
</html>
