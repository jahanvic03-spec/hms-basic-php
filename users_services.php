<?php
include "db.php"; // Connect to DB

// Fetch all doctors
$sql = "SELECT doctor_name, specialty, degree FROM doctors ORDER BY doctor_name ASC";
$result = $conn->query($sql);
?>
    <header class="main-header">
        <div class="logo">
            <h1>Healthcare Hospital</h1>
        </div>
       
    </header>

<section class="about">
        <h2>About Us</h2>
        <p>Healthcare Hospital has been serving our community for over 20 years. 
           We offer advanced medical treatments, modern facilities, and a team of 
           experienced doctors dedicated to providing the best care possible.</p>
    </section>
<!DOCTYPE html>
<html>
<head>
    <title>Our Doctors - Hospital Services</title>

      <link rel="stylesheet" href="styles.css">
</head>
<body>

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

    <!-- Appointment booking link -->
    <a href="patient_appointment.php" class="appointment-link">Book an Appointment</a>

</body>
<footer>
        <p>© 2025 Healthcare Hospital. All rights reserved.</p>
    </footer>

</html>
