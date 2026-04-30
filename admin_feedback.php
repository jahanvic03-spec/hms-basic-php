<?php
include "db.php";

// Fetch all feedback from database
$sql = "SELECT * FROM feedback ORDER BY id DESC";
$result = $conn->query($sql);
?>
   

<!DOCTYPE html>
<html>
<head>
    <header class="main-header">
        <div class="logo">
            <h1>Healthcare Hospital</h1>
        </div>
        
    </header>

    <title>Admin - View Feedback</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>All User Feedback</h2>
    <a href="services.php" class="back-link">&larr; Back to Services</a>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Feedback</th>
                <th>Submitted On</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['message']); ?></td>
                <td><?php echo $row['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <div class="no-feedback">No feedback submitted yet.</div>
    <?php endif; ?>
</body>
<footer>
        <p>© 2025 Healthcare Hospital. All rights reserved.</p>
    </footer>

</html>
